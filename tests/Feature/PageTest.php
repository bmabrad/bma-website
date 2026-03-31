<?php

it('home page returns 200', function () {
    $this->get('/')->assertStatus(200);
});

it('about page returns 200', function () {
    $this->get('/about')->assertStatus(200);
});

it('contact page returns 200', function () {
    $this->get('/contact')->assertStatus(200);
});

it('home page contains the hero heading', function () {
    $this->get('/')
        ->assertSee('Stop doing the work AI should be doing for you');
});

it('home page contains the capture box label', function () {
    $this->get('/')
        ->assertSee('Get the free guide');
});

it('about page contains the intro name', function () {
    $this->get('/about')
        ->assertSee("Hi, I'm Brad", false);
});

it('about page contains the philosophy section', function () {
    $this->get('/about')
        ->assertSee('The philosophy');
});

it('contact page contains the heading', function () {
    $this->get('/contact')
        ->assertSee('Get in touch');
});

it('privacy policy page returns 200', function () {
    $this->get('/privacy')->assertStatus(200);
});

it('terms of use page returns 200', function () {
    $this->get('/terms')->assertStatus(200);
});

it('privacy policy page contains the text Privacy policy', function () {
    $this->get('/privacy')
        ->assertSee('Privacy policy');
});

it('privacy policy page contains Australian Privacy Act reference', function () {
    $this->get('/privacy')
        ->assertSee('Australian Privacy Act 1988');
});

it('terms of use page contains the text Terms of use', function () {
    $this->get('/terms')
        ->assertSee('Terms of use');
});

it('terms of use page contains governing law reference', function () {
    $this->get('/terms')
        ->assertSee('governed by the laws of Australia');
});

it('home page contains a link to privacy', function () {
    $this->get('/')
        ->assertSee('/privacy', false);
});

it('home page contains a link to terms', function () {
    $this->get('/')
        ->assertSee('/terms', false);
});
