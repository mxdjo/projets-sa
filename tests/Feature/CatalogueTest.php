<?php

use App\Models\Article;
use App\Models\Parametre;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Parametre::ecrire(Parametre::WHATSAPP, '2250700000000'));

it('affiche les articles avec prix, stock et lien WhatsApp vers la responsable', function () {
    $article = Article::factory()->create(['nom' => 'Pagne HU bleu nuit', 'prix' => 10000, 'stock' => 3]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Pagne HU bleu nuit')
        ->assertSee('10 000 FCFA')
        ->assertSee('3 disponibles')
        ->assertSee('https://wa.me/2250700000000?text=', false);

    expect($article->messageCommande(2))
        ->toBe("Bonjour, je souhaite commander 2 × « Pagne HU bleu nuit » (10 000 FCFA l'unité). Total : 20 000 FCFA.\n"
            ."Réf. {$article->id} : ".route('article', $article));
});

it("relie chaque carte du catalogue à la page de l'article", function () {
    $article = Article::factory()->create(['nom' => 'Sac brodé']);

    $this->get('/')->assertSee('href="'.route('article', $article).'"', false);
});

it("affiche la page d'un article avec l'aperçu WhatsApp (Open Graph)", function () {
    Storage::fake('public');
    Storage::disk('public')->put('articles/sac.jpg', 'x');
    $article = Article::factory()->create([
        'nom' => 'Sac brodé', 'categorie' => 'Sacs', 'prix' => 12000, 'stock' => 3, 'photo' => 'articles/sac.jpg',
    ]);

    $this->get("/articles/{$article->id}")->assertOk()
        ->assertSee('<meta property="og:title" content="Sac brodé · 12 000 FCFA">', false)
        ->assertSee('<meta property="og:image" content="'.Storage::disk('public')->url('articles/sac.jpg').'">', false)
        ->assertSee('<meta property="og:url" content="'.route('article', $article).'">', false)
        ->assertSee('Réf. '.$article->id)
        ->assertSee('https://wa.me/2250700000000?text=', false)
        ->assertSee(rawurlencode('Réf. '.$article->id.' : '.route('article', $article)), false);
});

it("n'annonce pas d'image d'aperçu sans photo et gère la rupture et les articles inconnus", function () {
    $article = Article::factory()->create(['stock' => 0, 'photo' => null]);

    $this->get("/articles/{$article->id}")->assertOk()
        ->assertDontSee('og:image', false)->assertSee('Rupture de stock')->assertDontSee('https://wa.me/', false);
    $this->get('/articles/999999')->assertNotFound();
});

it("utilise le numéro WhatsApp propre à l'article s'il existe", function () {
    Article::factory()->create(['whatsapp' => '2250500000000']);

    $this->get('/')->assertSee('https://wa.me/2250500000000?text=', false);
});

it('indique la rupture de stock sans lien de commande', function () {
    Article::factory()->create(['stock' => 0]);

    $this->get('/')->assertSee('Rupture de stock')->assertDontSee('https://wa.me/', false);
});

it('filtre par catégorie', function () {
    Article::factory()->create(['nom' => 'Pagne rouge', 'categorie' => 'Pagnes']);
    Article::factory()->create(['nom' => 'Sac brodé', 'categorie' => 'Sacs']);

    $this->get('/?categorie=Sacs')->assertSee('Sac brodé')->assertDontSee('Pagne rouge');
    $this->get('/?categorie=Inconnue')->assertSee('Sac brodé')->assertSee('Pagne rouge');
});

it("ordonne les filtres selon la liste des catégories et n'affiche que celles utilisées", function () {
    Article::factory()->create(['categorie' => 'Parapluies']);
    Article::factory()->create(['categorie' => 'Pagnes']);
    Article::factory()->create(['categorie' => 'Tasses']);

    $this->get('/')->assertSeeInOrder(['Tous', 'Pagnes', 'Tasses', 'Parapluies'])->assertDontSee('Bracelets');
});

it('affiche un bouton de connexion pour les visiteurs, remplacé par le menu une fois connecté', function () {
    $bouton = 'class="btn alt petit" href="'.route('admin.connexion').'"';

    $this->get('/')->assertSee($bouton, false);
    $this->get('/admin/connexion')->assertDontSee($bouton, false);

    $this->actingAs(User::factory()->create())->get('/')
        ->assertDontSee($bouton, false)->assertSee('Se déconnecter');
});
