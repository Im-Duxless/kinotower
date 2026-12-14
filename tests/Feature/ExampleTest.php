<?php

test('the application opens the admin panel from the root URL', function () {
    $this->get('/')->assertRedirect('/admin');
});
