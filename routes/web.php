<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Home
Volt::route('/', 'pages.home')->name('home');

// Blog
Volt::route('/blog-grid', 'pages.blog-grid')->name('blog.grid');
Volt::route('/blog-single', 'pages.blog-single')->name('blog.single');

// Halaman 404 custom
Volt::route('/404', 'pages.404')->name('404');

// Auth custom (kalau tidak pakai Laravel Breeze/Jetstream)
Volt::route('/login', 'pages.login')->name('login');
Volt::route('/register', 'pages.register')->name('register');





