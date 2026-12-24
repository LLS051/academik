<?php

test('the home page leads to the login screen', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('login'));
});
