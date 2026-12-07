<?php

use App\Models\Article;
use App\Models\Parametre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->admin()->create(['identifiant' => 'responsable', 'password' => 'secret123']);
    $this->contributeur = User::factory()->create(['identifiant' => 'awa', 'nom' => 'Awa', 'password' => 'secret123']);
});

describe('tableau de bord', function () {
    it("est réservé à l'administrateur", function () {
        $this->actingAs($this->contributeur)->get('/admin/tableau-de-bord')->assertForbidden();
        $this->actingAs($this->contributeur)->put('/admin/parametres', ['whatsapp' => '2250711223344'])->assertForbidden();
        $this->actingAs($this->contributeur)->post('/admin/comptes', [])->assertForbidden();
    });

    it('affiche les chiffres, le numéro et les comptes', function () {
        Parametre::ecrire(Parametre::WHATSAPP, '2250700000000');
        Article::factory()->create(['stock' => 4]);
        Article::factory()->create(['stock' => 0]);

        $this->actingAs($this->admin)->get('/admin/tableau-de-bord')->assertOk()
            ->assertSee('2250700000000')->assertSee('En rupture')->assertSee('awa');
    });

    it('indique quel membre a ajouté chaque article et filtre par membre', function () {
        $fatou = User::factory()->create(['nom' => 'Fatou Diallo', 'identifiant' => 'fatou']);
        Article::factory()->for($this->contributeur, 'auteur')->create(['nom' => 'Sac de Awa']);
        Article::factory()->for($fatou, 'auteur')->create(['nom' => 'Tasse de Fatou']);
        Article::factory()->create(['nom' => 'Article orphelin']);

        $this->actingAs($this->admin)->get('/admin/tableau-de-bord')
            ->assertSeeInOrder(['Sac de Awa', 'Awa (awa)'])
            ->assertSeeInOrder(['Tasse de Fatou', 'Fatou Diallo (fatou)'])
            ->assertSee('Article orphelin');

        $this->get('/admin/tableau-de-bord?membre='.$fatou->id)
            ->assertSee('Tasse de Fatou')->assertDontSee('Sac de Awa')->assertDontSee('Article orphelin');
        $this->get('/admin/tableau-de-bord?membre=aucun')
            ->assertSee('Article orphelin')->assertDontSee('Tasse de Fatou');
        $this->get('/admin/tableau-de-bord?membre=999999')->assertSee('Sac de Awa')->assertSee('Tasse de Fatou');
    });

    it('enregistre le numéro WhatsApp de la responsable', function () {
        $this->actingAs($this->admin)->put('/admin/parametres', ['whatsapp' => '00225 07 11 22 33 44'])->assertSessionHasNoErrors();
        expect(Parametre::whatsappResponsable())->toBe('2250711223344');

        $this->put('/admin/parametres', ['whatsapp' => 'abc'])->assertSessionHasErrors('whatsapp');
    });
});

describe('comptes', function () {
    it('crée un compte contributeur qui peut se connecter', function () {
        $this->actingAs($this->admin)->post('/admin/comptes', [
            'identifiant' => 'fatou', 'nom' => 'Fatou', 'role' => 'contributeur', 'password' => 'bienvenue1',
        ])->assertSessionHasNoErrors();

        $compte = User::query()->where('identifiant', 'fatou')->sole();
        expect($compte->role)->toBe('contributeur')->and(Hash::check('bienvenue1', $compte->password))->toBeTrue();
    });

    it('refuse un identifiant déjà pris ou un mot de passe trop court', function () {
        $this->actingAs($this->admin)->post('/admin/comptes', [
            'identifiant' => 'awa', 'nom' => 'X', 'role' => 'contributeur', 'password' => 'court',
        ])->assertSessionHasErrors(['identifiant', 'password']);
    });

    it('désactive un compte et réinitialise son mot de passe', function () {
        $this->actingAs($this->admin)->put("/admin/comptes/{$this->contributeur->id}", [
            'nom' => 'Awa K.', 'role' => 'contributeur', 'password' => 'nouveau123',
        ])->assertSessionHasNoErrors();

        $compte = $this->contributeur->fresh();
        expect($compte->actif)->toBeFalse()->and($compte->nom)->toBe('Awa K.')
            ->and(Hash::check('nouveau123', $compte->password))->toBeTrue();
    });

    it("empêche l'administrateur de se retirer ses droits ou de se supprimer", function () {
        $this->actingAs($this->admin)->put("/admin/comptes/{$this->admin->id}", ['nom' => 'R', 'role' => 'contributeur', 'actif' => 1])
            ->assertSessionHasErrors('role');
        $this->delete("/admin/comptes/{$this->admin->id}")->assertSessionHasErrors('role');
        expect($this->admin->fresh()->role)->toBe('admin');
    });

    it('supprime un compte en gardant ses articles', function () {
        $article = Article::factory()->for($this->contributeur, 'auteur')->create();

        $this->actingAs($this->admin)->delete("/admin/comptes/{$this->contributeur->id}")->assertSessionHasNoErrors();

        expect(User::query()->find($this->contributeur->id))->toBeNull()
            ->and($article->fresh()->user_id)->toBeNull();
    });
});

describe('articles', function () {
    it('laisse un contributeur ajouter un article (photo, nom, catégorie, prix, quantité)', function () {
        $this->actingAs($this->contributeur)->post('/admin/articles', [
            'nom' => 'Sac brodé', 'categorie' => 'Sacs', 'prix' => 12000, 'stock' => 4,
            'photo' => UploadedFile::fake()->image('p.png', 1600, 1200),
            'whatsapp' => '2250500000000', // ignoré pour un contributeur
        ])->assertRedirect('/admin/articles')->assertSessionHasNoErrors();

        $article = Article::query()->sole();
        expect($article->user_id)->toBe($this->contributeur->id)
            ->and($article->categorie)->toBe('Sacs')
            ->and($article->whatsapp)->toBeNull();
        Storage::disk('public')->assertExists($article->photo);
        expect(getimagesizefromstring(Storage::disk('public')->get($article->photo))[0])->toBe(700);
    });

    it('exige une photo et des valeurs valides à la création', function () {
        $this->actingAs($this->contributeur)->post('/admin/articles', ['nom' => '', 'categorie' => 'Voitures', 'prix' => 0, 'stock' => -1])
            ->assertSessionHasErrors(['photo', 'nom', 'categorie', 'prix', 'stock']);
        expect(Article::query()->count())->toBe(0);
    });

    it("permet à l'administrateur de fixer un WhatsApp spécifique", function () {
        $this->actingAs($this->admin)->post('/admin/articles', [
            'nom' => 'Sac', 'prix' => 5000, 'stock' => 2, 'categorie' => 'Sacs',
            'whatsapp' => '+225 05 00 00 00 00', 'photo' => UploadedFile::fake()->image('s.jpg'),
        ])->assertSessionHasNoErrors();

        expect(Article::query()->sole())->categorie->toBe('Sacs')->whatsapp->toBe('2250500000000');
    });

    it("ne montre au contributeur que ses articles et l'empêche de toucher aux autres", function () {
        $sien = Article::factory()->for($this->contributeur, 'auteur')->create(['nom' => 'Mon pagne']);
        $autre = Article::factory()->for($this->admin, 'auteur')->create(['nom' => 'Pagne de la responsable']);

        $this->actingAs($this->contributeur)->get('/admin/articles')
            ->assertSee('Mon pagne')->assertDontSee('Pagne de la responsable');
        $this->get("/admin/articles/{$autre->id}/modifier")->assertForbidden();
        $this->put("/admin/articles/{$autre->id}", ['nom' => 'X', 'categorie' => 'Autres', 'prix' => 1, 'stock' => 1])->assertForbidden();
        $this->delete("/admin/articles/{$autre->id}")->assertForbidden();

        $this->put("/admin/articles/{$sien->id}", ['nom' => 'Mon pagne', 'categorie' => 'Pagnes', 'prix' => 9000, 'stock' => 0])->assertSessionHasNoErrors();
        expect($sien->fresh()->stock)->toBe(0);
    });

    it('accepte un prix qui n\'est pas un multiple de 100', function () {
        $this->actingAs($this->contributeur)->post('/admin/articles', [
            'nom' => 'Tasse', 'categorie' => 'Tasses', 'prix' => 12350, 'stock' => 3,
            'photo' => UploadedFile::fake()->image('t.jpg'),
        ])->assertSessionHasNoErrors();

        expect(Article::query()->sole()->prix)->toBe(12350);
    });

    it("fait pivoter la photo envoyée selon l'angle choisi", function () {
        $this->actingAs($this->contributeur)->post('/admin/articles', [
            'nom' => 'Parapluie', 'categorie' => 'Parapluies', 'prix' => 5000, 'stock' => 1,
            'photo' => UploadedFile::fake()->image('p.jpg', 1600, 1200), 'rotation' => 90,
        ])->assertSessionHasNoErrors();

        [$largeur, $hauteur] = getimagesizefromstring(Storage::disk('public')->get(Article::query()->sole()->photo));
        expect([$largeur, $hauteur])->toBe([525, 700]); // 700×525 tourné d'un quart
    });

    it("fait pivoter la photo d'un article existant sans nouvel envoi", function () {
        $this->actingAs($this->contributeur)->post('/admin/articles', [
            'nom' => 'Verre', 'categorie' => 'Verres', 'prix' => 2000, 'stock' => 6,
            'photo' => UploadedFile::fake()->image('v.jpg', 800, 400),
        ]);
        $article = Article::query()->sole();
        $ancienne = $article->photo;

        $this->put("/admin/articles/{$article->id}", [
            'nom' => 'Verre', 'categorie' => 'Verres', 'prix' => 2000, 'stock' => 6, 'rotation' => 270,
        ])->assertSessionHasNoErrors();

        $nouvelle = $article->fresh()->photo;
        expect($nouvelle)->not->toBe($ancienne);
        Storage::disk('public')->assertMissing($ancienne);
        expect(array_slice(getimagesizefromstring(Storage::disk('public')->get($nouvelle)), 0, 2))->toBe([350, 700]);
    });

    it('refuse un angle de rotation non prévu', function () {
        $article = Article::factory()->for($this->contributeur, 'auteur')->create();

        $this->actingAs($this->contributeur)->put("/admin/articles/{$article->id}", [
            'nom' => $article->nom, 'categorie' => $article->categorie, 'prix' => 1000, 'stock' => 1, 'rotation' => 45,
        ])->assertSessionHasErrors('rotation');
    });

    it("remplace la photo et supprime l'ancienne", function () {
        $article = Article::factory()->create(['photo' => 'articles/ancienne.jpg']);
        Storage::disk('public')->put('articles/ancienne.jpg', 'x');

        $this->actingAs($this->admin)->put("/admin/articles/{$article->id}", [
            'nom' => $article->nom, 'categorie' => 'Tasses', 'prix' => 9000, 'stock' => 2, 'photo' => UploadedFile::fake()->image('n.jpg'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('articles/ancienne.jpg');
        Storage::disk('public')->assertExists($article->fresh()->photo);
    });

    it('supprime un article et sa photo', function () {
        $article = Article::factory()->create(['photo' => 'articles/p.jpg']);
        Storage::disk('public')->put('articles/p.jpg', 'x');

        $this->actingAs($this->admin)->delete("/admin/articles/{$article->id}")->assertRedirect('/admin/articles');

        expect(Article::query()->count())->toBe(0);
        Storage::disk('public')->assertMissing('articles/p.jpg');
    });
});

it('permet à chacun de changer son mot de passe avec le mot de passe actuel', function () {
    $this->actingAs($this->contributeur)->put('/admin/mon-compte', [
        'mot_de_passe_actuel' => 'faux', 'password' => 'nouveau123', 'password_confirmation' => 'nouveau123',
    ])->assertSessionHasErrors('mot_de_passe_actuel');

    $this->put('/admin/mon-compte', [
        'mot_de_passe_actuel' => 'secret123', 'password' => 'nouveau123', 'password_confirmation' => 'nouveau123',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('nouveau123', $this->contributeur->fresh()->password))->toBeTrue();
});

it('affiche toutes les pages du back office', function () {
    $article = Article::factory()->for($this->contributeur, 'auteur')->create();

    foreach ([$this->admin, $this->contributeur] as $compte) {
        $this->actingAs($compte);
        $this->get('/admin/articles')->assertOk();
        $this->get("/admin/articles/{$article->id}/modifier")->assertOk();
        $this->get('/admin/mon-compte')->assertOk();
    }
    $this->actingAs($this->contributeur)->get('/admin/articles')->assertDontSee('Tableau de bord')->assertDontSee('WhatsApp spécifique');
    $this->actingAs($this->admin)->get('/admin/articles')->assertSee('Tableau de bord')->assertSee('WhatsApp spécifique');
});
