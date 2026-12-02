<?php

test('the application redirects to the students dashboard', function () {
    $this->get('/')->assertRedirect(route('students.index'));
});
