<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\UserController;
// دلوقتي ممكن تستخدم ال الكنترولير من غير ماتعمل ليه  use
// بتقوم باستخدم ال prefix  لعدم تكرار الاسم 
Route::get('/', function () {
    return view('welcome');
});

/*
    عاوز لما تخلص تعمل الجزئية بتاعت لما المستخدم يبحث 
    عن صفحة مش موجودة يودية تلقائي لصفحة انت بتحددها 

    عاوز اعمل لاضافة برده بس لما النت يشتغل عاوز اخلي الصورة تبقا  async  باستخدم ال ajax
*/

Route::group(['middelware' => 'auth'],function(){

});

Route::group(['middelware'=> 'guest'],function(){
    Route::group(['prefix' => 'users'] , function() {
        Route::get('/', 'UserController@index')->name('users.index');
        Route::get('/create','UserController@create')->name('users.create');
        Route::post('/','UserController@store')->name('users.store');
        Route::get('/{user}/edit','UserController@edit')->name('users.edit');
        Route::put('/{user}','UserController@update')->name('users.update');
        Route::delete('/{user}','UserController@destroy')->name('users.destroy');
        Route::delete('forceDelete/{user}','UserController@forceDelete')->name('users.forceDelete');
        Route::post('restore/{user}','UserController@restore')->name('users.restore');
    });
});

