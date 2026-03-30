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
