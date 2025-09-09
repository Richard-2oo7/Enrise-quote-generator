<?php

use App\Models\User;

test('redirecting to login page when the user is not authenticated', function () {
    $response = $this->get('/');
    $response->assertRedirect('/login');
});

test('access to the home page when the user is authenticated', function () {
    $user = User::factory()->make();
    $response = $this->actingAs($user)->get('/');
    $response->assertStatus(200);
});

test('fetching quotes', function () {
    $numberOfQuotes = 2;
    
    $response = $this->get('/getquotes/' . $numberOfQuotes);
    $response->assertStatus(200);

    $quotes = $response->json();

    // test if the quotes is an array 
    $this->assertIsArray($quotes);

    // test number of quotes
    $this->assertCount($numberOfQuotes, $quotes);
});