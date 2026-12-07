<?php

use App\Models\User;

it('protège le back office', function () {
    $this->get('/admin')->assertRedirect('/admin/connexion');
});

it('connecte avec identifiant et mot de passe', function () {
    User::factory()->create(['identifiant' => 'responsable', 'password' => 'secret123']);

    $this->post('/admin/connexion', ['identifiant' => 'responsable', 'password' => 'secret123'])
        ->assertRedirect('/admin');
    $this->assertAuthenticated();
});

it("oriente l'administrateur vers le tableau de bord et le contributeur vers ses articles", function () {
    $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertRedirect('/admin/tableau-de-bord');
    $this->actingAs(User::factory()->create())->get('/admin')->assertRedirect('/admin/articles');
});

it('refuse un compte désactivé et déconnecte un compte désactivé en cours de session', function () {
    $compte = User::factory()->create(['identifiant' => 'awa', 'password' => 'secret123', 'actif' => false]);

    $this->post('/admin/connexion', ['identifiant' => 'awa', 'password' => 'secret123'])->assertSessionHasErrors('identifiant');
    $this->assertGuest();

    $this->actingAs($compte)->get('/admin/articles')->assertRedirect('/admin/connexion');
    $this->assertGuest();
});

it('refuse un mauvais mot de passe puis bloque après 5 essais', function () {
    User::factory()->create(['identifiant' => 'responsable', 'password' => 'secret123']);

    foreach (range(1, 5) as $i) {
        $this->post('/admin/connexion', ['identifiant' => 'responsable', 'password' => 'faux'])
            ->assertSessionHasErrors(['identifiant' => 'Identifiant ou mot de passe incorrect.']);
    }
    $this->post('/admin/connexion', ['identifiant' => 'responsable', 'password' => 'secret123'])
        ->assertSessionHasErrors('identifiant');
    $this->assertGuest();
});

it('déconnecte', function () {
    $this->actingAs(User::factory()->create())->post('/admin/deconnexion')->assertRedirect('/');
    $this->assertGuest();
});
