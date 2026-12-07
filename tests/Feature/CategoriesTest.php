<?php

use App\Models\Article;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->admin()->create();
    $this->membre = User::factory()->create();
});

it('démarre avec les catégories de départ, « Autres » en dernier', function () {
    expect(Categorie::noms()->all())->toBe([
        'Pagnes', 'Sacs', 'Nappes de table', 'Verres', 'Tasses', 'Chaînes', 'Bracelets', 'Parapluies', 'Autres',
    ]);
});

it("permet à l'administrateur d'ajouter une catégorie, placée avant « Autres »", function () {
    $this->actingAs($this->admin)->post('/admin/categories', ['nom' => '  Porte-clés ', 'emoji' => '🔑'])
        ->assertRedirect(route('admin.tableau-de-bord').'#categories')->assertSessionHasNoErrors();

    expect(Categorie::noms()->slice(-2)->values()->all())->toBe(['Porte-clés', 'Autres'])
        ->and(Categorie::emojiDe('Porte-clés'))->toBe('🔑');

    $this->post('/admin/categories', ['nom' => 'Sacs'])->assertSessionHasErrors('nom');
});

it('rend une nouvelle catégorie utilisable par les membres et visible au catalogue', function () {
    Categorie::query()->create(['nom' => 'Porte-clés', 'position' => Categorie::prochainePosition()]);

    $this->actingAs($this->membre)->get('/admin/articles')->assertSee('<option value="Porte-clés"', false);
    $this->post('/admin/articles', [
        'nom' => 'Porte-clés Satsang', 'categorie' => 'Porte-clés', 'prix' => 1500, 'stock' => 20,
        'photo' => UploadedFile::fake()->image('p.jpg'),
    ])->assertSessionHasNoErrors();

    Article::factory()->create(['categorie' => 'Sacs']);

    $this->get('/')->assertSee('Porte-clés Satsang')->assertSee('categorie=Porte-cl%C3%A9s', false);
});

it('renomme une catégorie et met à jour ses articles', function () {
    $article = Article::factory()->create(['categorie' => 'Chaînes']);
    $categorie = Categorie::query()->where('nom', 'Chaînes')->sole();

    $this->actingAs($this->admin)->put("/admin/categories/{$categorie->id}", ['nom' => 'Colliers', 'emoji' => '📿'])
        ->assertSessionHasNoErrors();

    expect($categorie->fresh()->nom)->toBe('Colliers')
        ->and($article->fresh()->categorie)->toBe('Colliers');
});

it('refuse de supprimer une catégorie utilisée, et supprime une catégorie vide', function () {
    Article::factory()->create(['categorie' => 'Verres']);
    $verres = Categorie::query()->where('nom', 'Verres')->sole();
    $tasses = Categorie::query()->where('nom', 'Tasses')->sole();

    $this->actingAs($this->admin)->delete("/admin/categories/{$verres->id}")->assertSessionHasErrors('nom');
    $this->delete("/admin/categories/{$tasses->id}")->assertSessionHasNoErrors();

    expect(Categorie::noms())->toContain('Verres')->not->toContain('Tasses');
});

it('réserve la gestion des catégories à l\'administrateur', function () {
    $categorie = Categorie::query()->first();

    $this->actingAs($this->membre)->post('/admin/categories', ['nom' => 'X'])->assertForbidden();
    $this->put("/admin/categories/{$categorie->id}", ['nom' => 'X'])->assertForbidden();
    $this->delete("/admin/categories/{$categorie->id}")->assertForbidden();
});

it("affiche un bandeau de succès après l'ajout d'un article", function () {
    $this->actingAs($this->membre)->followingRedirects()->post('/admin/articles', [
        'nom' => 'Tasse bleue', 'categorie' => 'Tasses', 'prix' => 3000, 'stock' => 5,
        'photo' => UploadedFile::fake()->image('t.jpg'),
    ])->assertOk()->assertSee('class="bandeau ok"', false)->assertSee('✅ « Tasse bleue » a été ajouté avec succès au catalogue.');
});
