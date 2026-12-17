<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Public header pages (front-end only, no controllers yet)

// About Us
Route::view('/about/philosophy', 'pages.about.philosophy')->name('about.philosophy');
Route::view('/about/background', 'pages.about.background')->name('about.background');
Route::view('/about/seal', 'pages.about.seal')->name('about.seal');
Route::view('/about/hymn', 'pages.about.hymn')->name('about.hymn');
Route::view('/about/data-privacy', 'pages.about.data-privacy')->name('about.data-privacy');
Route::view('/about/board-of-trustees', 'pages.about.board-of-trustees')->name('about.board-of-trustees');

// Administration
Route::view('/administration/chairman', 'pages.administration.chairman')->name('administration.chairman');
Route::view('/administration/president', 'pages.administration.president')->name('administration.president');
Route::view('/administration/vice-president', 'pages.administration.vice-president')->name('administration.vice-president');
Route::view('/administration/vp-finance', 'pages.administration.vp-finance')->name('administration.vp-finance');
Route::view('/administration/vpaa', 'pages.administration.vpaa')->name('administration.vpaa');
Route::view('/administration/offices', 'pages.administration.offices')->name('administration.offices');

// Academics
Route::view('/academics/basic-education', 'pages.academics.basic-education')->name('academics.basic-education');
Route::view('/academics/shs', 'pages.academics.shs')->name('academics.shs');
Route::view('/academics/tech-voc', 'pages.academics.tech-voc')->name('academics.tech-voc');
Route::view('/academics/college', 'pages.academics.college')->name('academics.college');
Route::view('/academics/departments', 'pages.academics.departments')->name('academics.departments');

// Admissions
Route::view('/admissions/offerings', 'pages.admissions.offerings')->name('admissions.offerings');
Route::view('/admissions/requirements', 'pages.admissions.requirements')->name('admissions.requirements');
Route::view('/admissions/procedures', 'pages.admissions.procedures')->name('admissions.procedures');
Route::view('/admissions/scholarships', 'pages.admissions.scholarships')->name('admissions.scholarships');
Route::view('/admissions/test-results', 'pages.admissions.test-results')->name('admissions.test-results');

// Student Life
Route::view('/student-life/publications', 'pages.student-life.publications')->name('student-life.publications');
Route::view('/student-life/organizations', 'pages.student-life.organizations')->name('student-life.organizations');
Route::view('/student-life/activities', 'pages.student-life.activities')->name('student-life.activities');
Route::view('/student-life/achievements', 'pages.student-life.achievements')->name('student-life.achievements');

// News & Events
Route::view('/news', 'pages.news.index')->name('news.index');
Route::view('/events', 'pages.events.index')->name('events.index');

// University Services
Route::view('/services', 'pages.services.index')->name('services.index');
Route::view('/services/consultation', 'pages.services.consultation')->name('services.consultation');

// Login button, Student Portal and Employee Portal
Route::view('/login', 'auth.login')->name('login');
