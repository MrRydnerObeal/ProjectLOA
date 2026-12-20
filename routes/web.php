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

// Admin and Offices
Route::view('/administration/chairman', 'pages.administration.chairman')->name('administration.chairman');
Route::view('/administration/president', 'pages.administration.president')->name('administration.president');
Route::view('/administration/vice-president', 'pages.administration.vice-president')->name('administration.vice-president');
Route::view('/administration/vp-finance', 'pages.administration.vp-finance')->name('administration.vp-finance');
Route::view('/administration/vpaa', 'pages.administration.vpaa')->name('administration.vpaa');
Route::view('/administration/offices', 'pages.administration.offices')->name('administration.offices');
Route::view('/administration/vp-administration', 'pages.administration.vp-administration')->name('administration.vp-administration');
Route::view('/administration/vp-planning-development', 'pages.administration.vp-planning-development')->name('administration.vp-planning-development');
Route::view('/administration/vp-basic-education', 'pages.administration.vp-basic-education')->name('administration.vp-basic-education');
Route::view('/administration/registrar', 'pages.administration.registrar')->name('administration.registrar');
Route::view('/administration/student-affairs', 'pages.administration.student-affairs')->name('administration.student-affairs');
Route::view('/administration/finance', 'pages.administration.finance')->name('administration.finance');
Route::view('/administration/research-innovation-development', 'pages.administration.research-innovation-development')->name('administration.research-innovation-development');
Route::view('/administration/library', 'pages.administration.library')->name('administration.library');
Route::view('/administration/guidance-counseling', 'pages.administration.guidance-counseling')->name('administration.guidance-counseling');
Route::view('/administration/career-placement', 'pages.administration.career-placement')->name('administration.career-placement');
Route::view('/administration/medical-dental', 'pages.administration.medical-dental')->name('administration.medical-dental');
Route::view('/administration/sports-cultural', 'pages.administration.sports-cultural')->name('administration.sports-cultural');
Route::view('/administration/it-management', 'pages.administration.it-management')->name('administration.it-management');
Route::view('/administration/physical-facilities', 'pages.administration.physical-facilities')->name('administration.physical-facilities');

// Academics
Route::view('/academics/basic-education', 'pages.academics.basic-education')->name('academics.basic-education');
Route::view('/academics/shs', 'pages.academics.shs')->name('academics.shs');
Route::view('/academics/tech-voc', 'pages.academics.tech-voc')->name('academics.tech-voc');
Route::view('/academics/college', 'pages.academics.college')->name('academics.college');
Route::view('/academics/departments', 'pages.academics.departments')->name('academics.departments');
Route::view('/academics/directory', 'pages.academics.directory')->name('academics.directory');
Route::view('/academics/colleges/arts-and-sciences', 'pages.academics.colleges.arts-and-sciences')->name('academics.arts-and-sciences');
Route::view('/academics/colleges/accountancy', 'pages.academics.colleges.accountancy')->name('academics.accountancy');
Route::view('/academics/colleges/business-administration', 'pages.academics.colleges.business-administration')->name('academics.business-administration');
Route::view('/academics/colleges/computer-studies', 'pages.academics.colleges.computer-studies')->name('academics.computer-studies');
Route::view('/academics/colleges/customs-administration', 'pages.academics.colleges.customs-administration')->name('academics.customs-administration');
Route::view('/academics/colleges/criminal-justice', 'pages.academics.colleges.criminal-justice')->name('academics.criminal-justice');
Route::view('/academics/colleges/education', 'pages.academics.colleges.education')->name('academics.education');
Route::view('/academics/colleges/engineering', 'pages.academics.colleges.engineering')->name('academics.engineering');
Route::view('/academics/colleges/real-estate-management', 'pages.academics.colleges.real-estate-management')->name('academics.real-estate-management');
Route::view('/academics/colleges/tourism-and-hospitality-management', 'pages.academics.colleges.tourism-and-hospitality-management')->name('academics.tourism-and-hospitality-management');

// Admissions
Route::view('/admissions/offerings', 'pages.admissions.offerings')->name('admissions.offerings');
Route::view('/admissions/requirements', 'pages.admissions.requirements')->name('admissions.requirements');
// Procedures now live on the Requirements page; the old URL and route name still work.
Route::redirect('/admissions/procedures', '/admissions/requirements#admission-procedure')->name('admissions.procedures');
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

// Detail pages (the {slug} is passed to the view as $slug)
Route::view('/academics/programs/{slug}', 'pages.academics.program-show')->name('academics.program');
Route::view('/news/{slug}', 'pages.news.show')->name('news.show');
Route::view('/events/{slug}', 'pages.events.show')->name('events.show');

// Login button, Student Portal and Employee Portal
Route::view('/login', 'auth.login')->name('login');

// Portal (module 9). Front-end preview only.
// TODO backend: add ->middleware('auth') once AuthController and roles exist.
Route::prefix('portal')->name('portal.')->group(function () {
    Route::view('/student', 'portal.student')->name('student');
    Route::view('/employee', 'portal.employee')->name('employee');
    Route::view('/profile', 'portal.profile')->name('profile');
});

// Admin dashboard, accounts and CMS (modules 9 and 10). Front-end preview only.
// TODO backend: add ->middleware('auth') plus an admin-role check, and swap Route::view for the Admin controllers.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    Route::view('/accounts/students', 'admin.accounts.students')->name('accounts.students');
    Route::view('/accounts/employees', 'admin.accounts.employees')->name('accounts.employees');
    Route::view('/accounts/roles', 'admin.accounts.roles')->name('accounts.roles');

    Route::view('/cms/homepage', 'admin.cms.homepage')->name('cms.homepage');
    Route::view('/cms/about', 'admin.cms.about')->name('cms.about');
    Route::view('/cms/academics', 'admin.cms.academics')->name('cms.academics');
    Route::view('/cms/admissions', 'admin.cms.admissions')->name('cms.admissions');
    Route::view('/cms/news-events', 'admin.cms.news-events')->name('cms.news-events');
    Route::view('/cms/student-life', 'admin.cms.student-life')->name('cms.student-life');
    Route::view('/cms/media', 'admin.cms.media')->name('cms.media');
});
