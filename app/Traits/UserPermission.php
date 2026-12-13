<?php

namespace App\Traits;
use App\Permission;
use Auth;
trait UserPermission{
	public function checkRequestPermission(){

		if($activerole =Permission::find(Auth::user()->permission_id)){
			if(
				empty(json_decode($activerole->permission, true)['services']['list']) && \Route::is('admin.services') ||
				empty(json_decode($activerole->permission, true)['services']['add']) && \Route::is('admin.services_new') ||
				empty(json_decode($activerole->permission, true)['services']['edit']) && \Route::is('admin.services_edit') ||
				empty(json_decode($activerole->permission, true)['services']['delete']) && \Route::is('admin.services_delete') ||

				empty(json_decode($activerole->permission, true)['categories']['list']) && \Route::is('admin.categories') ||

				empty(json_decode($activerole->permission, true)['pages']['list']) && \Route::is('admin.pages') ||
				empty(json_decode($activerole->permission, true)['pages']['add']) && \Route::is('admin.pages_new') ||
				empty(json_decode($activerole->permission, true)['pages']['edit']) && \Route::is('admin.pages_edit') ||
				empty(json_decode($activerole->permission, true)['pages']['delete']) && \Route::is('admin.pages_delete') ||


				empty(json_decode($activerole->permission, true)['adsspace']['list']) && \Route::is('admin.adspace') ||

				empty(json_decode($activerole->permission, true)['menu']['list']) && \Route::is('admin.menus') ||

				empty(json_decode($activerole->permission, true)['gallery']['list']) && \Route::is('admin.gallery') ||
				empty(json_decode($activerole->permission, true)['gallery']['edit']) && \Route::is('admin.gallery_cataroyedit') ||
				empty(json_decode($activerole->permission, true)['gallery']['delete']) && \Route::is('admin.gallery_cataroydelete') ||

				empty(json_decode($activerole->permission, true)['noticenews']['list']) && \Route::is('admin.notice_news') ||
				empty(json_decode($activerole->permission, true)['noticenews']['add']) && \Route::is('admin.notice_news_add') ||
				empty(json_decode($activerole->permission, true)['noticenews']['edit']) && \Route::is('admin.notice_news_edit') ||
				empty(json_decode($activerole->permission, true)['noticenews']['delete']) && \Route::is('admin.notice_news_update') ||

				empty(json_decode($activerole->permission, true)['setting']['list']) && \Route::is('admin.setting') ||
				empty(json_decode($activerole->permission, true)['setting']['list']) && \Route::is('admin.mail_setting*') ||

				empty(json_decode($activerole->permission, true)['sliders']['list']) && \Route::is('admin.slider') ||
				empty(json_decode($activerole->permission, true)['sliders']['add']) && \Route::is('admin.slider_create') ||
				empty(json_decode($activerole->permission, true)['sliders']['edit']) && \Route::is('admin.slider_edit') ||
				empty(json_decode($activerole->permission, true)['sliders']['delete']) && \Route::is('admin.slider_delete') 

			){
				return abort('401');
			}
		}
	}
}