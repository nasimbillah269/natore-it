<?php

use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', 'WelcomeController@index')->name('index');
Route::get('/shared-hosting', 'WelcomeController@shared_hosting')->name('shared_hosting');
Route::get('/reseller-hosting', 'WelcomeController@reseller_hosting')->name('reseller_hosting');
Route::get('/wordpress-hosting', 'WelcomeController@wordpress_hosting')->name('wordpress_hosting');
Route::get('/e-commerce-hosting', 'WelcomeController@ecommerce_hosting')->name('ecommerce_hosting');
Route::get('/newspaper-web-hosting', 'WelcomeController@newspaper_hosting')->name('newspaper_hosting');
Route::get('/master-reseller-hosting', 'WelcomeController@master_reseller_hosting')->name('master_reseller_hosting');
Route::get('/alpha-master-reseller-hosting', 'WelcomeController@alpha_master_reseller_hosting')->name('alpha_master_reseller_hosting');

Route::get('/web-design', 'WelcomeController@web_design')->name('web_design');
Route::get('/multi-vendor-ecommerce', 'WelcomeController@multiVendorEcommerce')->name('multiVendorEcommerce');
Route::get('/software-solution', 'WelcomeController@softwareSolution')->name('softwareSolution');
Route::get('/pos-software', 'WelcomeController@posSoftware')->name('posSoftware');
Route::get('/crm-software', 'WelcomeController@crmSoftware')->name('crmSoftware');
Route::get('/erp-software', 'WelcomeController@erpSoftware')->name('erpSoftware');
Route::get('/ssl', 'WelcomeController@ssl')->name('ssl');
Route::get('/vps', 'WelcomeController@vps')->name('vps');
Route::get('/domain', 'WelcomeController@domain')->name('domain');
Route::get('/seo', 'WelcomeController@seo')->name('seo');
Route::get('/our-demo-hosting', 'WelcomeController@demo_hosting')->name('demo_hosting');
Route::get('/about-us', 'WelcomeController@about_us')->name('about_us');
Route::get('/our-team/{slug}', 'WelcomeController@our_team')->name('our_team');
Route::get('/portfolio', 'WelcomeController@portfolio')->name('portfolio');
Route::get('/blog', 'WelcomeController@blog')->name('blog');
Route::get('/blog-search', 'WelcomeController@blogSearch')->name('blogSearch');
Route::get('/category/{slug}', 'WelcomeController@category_blog')->name('category_blog');
Route::post('/blog/comment/{id}', 'WelcomeController@blog_comment')->name('blog_comment');
Route::get('/customer-opinion', 'WelcomeController@customer_opinion')->name('customer_opinion');
Route::post('/customer-opinion/review', 'WelcomeController@customer_opinion_review')->name('customer_opinion_review');
Route::get('/contact-us', 'WelcomeController@contact_us')->name('contact_us');

Route::get('/coupon', 'WelcomeController@coupon')->name('coupon');
Route::get('/refund-policy', 'WelcomeController@refund_policy')->name('refund_policy');
Route::get('/terms-of-service', 'WelcomeController@terms_service')->name('terms_service');
//Route::get('/site-map', 'WelcomeController@site_map')->name('site_map');
Route::get('/privacy-policy', 'WelcomeController@privacy_policy')->name('privacy_policy');
Route::get('/payment-method', 'WelcomeController@payment_method')->name('payment_method');
Route::post('/notifymail', 'WelcomeController@notifymail')->name('notifymail');

Route::post('/subscribe', 'WelcomeController@subscribe')->name('subscribe');
Route::post('/software-lead', 'WelcomeController@softwareLead')->middleware('throttle:10,1')->name('software_lead');

Route::get('/{slug}', 'WelcomeController@blog_view')->name('blog_view');

Route::get('/home', 'HomeController@index')->name('home');


/***************Admin route Control Start ***************/
Route::group(['prefix'=>'admin', 'as'=>'admin.','middleware'=>['auth','admin','permission']], function(){
	
	/*****************Dashboard Route Start******************/
	Route::get('/dashboard','AdminController@dashboard')->name('dashboard');
	Route::get('/my-profile','AdminController@my_profile')->name('my_profile');
	/*****************Dashboard Route End******************/

	/*****************Setting Route Start******************/
	Route::get('/setting','AdminController@setting')->name('setting');
	Route::post('/setting/update','AdminController@setting_update')->name('setting_update');
	Route::get('/setting/mail','AdminController@mail_setting')->name('mail_setting');
	Route::post('/setting/mail/update','AdminController@mail_setting_update')->name('mail_setting_update');
	Route::post('/setting/mail/test','AdminController@mail_setting_test')->middleware('throttle:5,1')->name('mail_setting_test');
	/*****************Setting Route End******************/

	/*****************Slider Route Start******************/
	Route::get('/slider','AdminController@slider')->name('slider');
	Route::post('/slider/create','AdminController@slider_create')->name('slider_create');
    Route::get('/slider/edit/{id}','AdminController@slider_edit')->name('slider_edit');
	Route::post('/slider/update/{id}','AdminController@slider_update')->name('slider_update');
	Route::get('/slider/delete/{id}','AdminController@slider_delete')->name('slider_delete');
	/*****************Slider Route End******************/

	/*****************Brand Route Start******************/
	Route::get('/brands','AdminController@brands')->name('brands');
	Route::post('/brands/post','AdminController@brands_post')->name('brands_post');
	Route::get('/brands/edit/{id}','AdminController@brands_edit')->name('brands_edit');
	Route::post('/brands/update/{id}','AdminController@brands_update')->name('brands_update');
	Route::get('/brands/delete/{id}','AdminController@brands_delete')->name('brands_delete');
	/*****************Brand Route End******************/

	/*****************Client Route Start******************/
	Route::get('/clients','AdminController@clients')->name('clients');
	Route::post('/clients/post','AdminController@clients_post')->name('clients_post');
	Route::get('/clients/edit/{id}','AdminController@clients_edit')->name('clients_edit');
	Route::post('/clients/update/{id}','AdminController@clients_update')->name('clients_update');
	Route::get('/clients/delete/{id}','AdminController@clients_delete')->name('clients_delete');

/*****************Software Leads (home page View Details popup)******************/
Route::get('/software-leads','AdminController@software_leads')->name('software_leads');
Route::post('/software-leads/delete/{id}','AdminController@software_leads_delete')->name('software_leads_delete');
/*****************Software Tabs (home page "Our Software Solutions")******************/
Route::get('/software-tabs','AdminController@software_tabs')->name('software_tabs');
Route::post('/software-tabs/post','AdminController@software_tabs_post')->name('software_tabs_post');
Route::post('/software-tabs/heading','AdminController@software_tabs_heading')->name('software_tabs_heading');
Route::get('/software-tabs/edit/{id}','AdminController@software_tabs_edit')->name('software_tabs_edit');
Route::post('/software-tabs/update/{id}','AdminController@software_tabs_update')->name('software_tabs_update');
Route::post('/software-tabs/delete/{id}','AdminController@software_tabs_delete')->name('software_tabs_delete');
	/*****************Client Route End******************/

	/*****************Pages Route Start******************/
	Route::get('/pages','AdminController@pages')->name('pages');
	Route::get('/pages/new','AdminController@pages_new')->name('pages_new');
	Route::post('/pages/add','AdminController@pages_add')->name('pages_add');
	Route::get('/pages/edit/{id}','AdminController@pages_edit')->name('pages_edit');
	Route::post('/pages/update/{id}','AdminController@pages_update')->name('pages_update');
	Route::get('/pages/delete/{id}','AdminController@pages_delete')->name('pages_delete');
	/*****************Pages Route End******************/

	/*****************Posts Route Start******************/
	Route::get('/posts','AdminController@posts')->name('posts');
	Route::get('/posts/new','AdminController@posts_new')->name('posts_new');
	Route::post('/posts/add','AdminController@posts_add')->name('posts_add');
	Route::get('/posts/edit/{id}','AdminController@posts_edit')->name('posts_edit');
	Route::post('/posts/update/{id}','AdminController@posts_update')->name('posts_update');
	Route::get('/posts/delete/{id}','AdminController@posts_delete')->name('posts_delete');
	Route::get('/posts/image/delete/{id}','AdminController@posts_image_delete')->name('posts_image_delete');
	Route::get('/posts/banner/delete/{id}','AdminController@posts_banner_delete')->name('posts_banner_delete');
	Route::post('/posts/alldelete','AdminController@posts_alldelete')->name('posts_alldelete');
	Route::get('/posts/categories','AdminController@posts_categories')->name('posts_categories');
	Route::get('/posts/categories/add','AdminController@posts_categories_add')->name('posts_categories_add');
	Route::get('/posts/categories/edit/{id}','AdminController@posts_categories_edit')->name('posts_categories_edit');

	Route::get('/posts/tags','AdminController@posts_tags')->name('posts_tags');
	Route::get('/posts/tags/add','AdminController@posts_tags_add')->name('posts_tags_add');
	Route::get('/posts/tags/edit/{id}','AdminController@posts_tags_edit')->name('posts_tags_edit');

	/*****************Posts Route Start******************/

	/*****************Category Route Start******************/
	Route::get('/categories','AdminController@categories')->name('categories');
	Route::get('/categories/add','AdminController@categories_add')->name('categories_add');
	Route::post('/categories/post','AdminController@categories_post')->name('categories_post');
	Route::get('/categories/edit/{id}','AdminController@categories_edit')->name('categories_edit');
	Route::get('/categories/imagedelete/{id}','AdminController@categories_imagedelete')->name('categories_imagedelete');
	Route::get('/categories/bannerdelete/{id}','AdminController@categories_bannerdelete')->name('categories_bannerdelete');
	Route::post('/categories/update/{id}','AdminController@categories_update')->name('categories_update');
	Route::get('/categories/delete/{id}','AdminController@categories_delete')->name('categories_delete');
	Route::post('/categories/alldelete','AdminController@categories_alldelete')->name('categories_alldelete');
	/*****************Category Route Start******************/



	/*****************Media Route Start******************/
	Route::get('/media','AdminController@media')->name('media');
	Route::post('/media/post','AdminController@media_post')->name('media_post');
	Route::get('/media/delete/{id}','AdminController@media_delete')->name('media_delete');
	/*****************Media Route End******************/
	
	
    /*****************portfolio Route Start******************/
    Route::get('/portfolio','AdminController@portfolio')->name('portfolio');
    Route::get('/portfolio/edit/{id}','AdminController@portfolio_edit')->name('portfolio_edit');
    Route::get('/portfolio/add','AdminController@portfolio_add')->name('portfolio_add');
    Route::get('/portfolio/image/{id}','AdminController@portfolio_image_edit')->name('portfolio_image_edit');
    Route::post('/portfolio/update/{id}','AdminController@portfolio_update')->name('portfolio_update');
    Route::get('/portfolio/image-delete/{id}','AdminController@portfolio_image_delete')->name('portfolio_image_delete');
    
    
    Route::any('/portfolio/category/{action}/{id?}','AdminController@categoryPortfolioAction')->name('categoryPortfolioAction');
    
    /*****************portfolio Route Start******************/
    
    
	/*****************Services Route Start******************/
	Route::get('/services','AdminController@services')->name('services');
	Route::get('/services/new','AdminController@services_new')->name('services_new');
	Route::post('/services/add','AdminController@services_add')->name('services_add');
	Route::get('/services/edit/{id}','AdminController@services_edit')->name('services_edit');
	Route::post('/services/update/{id}','AdminController@services_udpate')->name('services_udpate');
	Route::get('/services/delete/{id}','AdminController@services_delete')->name('services_delete');
    Route::post('/services/alldelete','AdminController@services_alldelete')->name('services_alldelete');
	/*****************Services Route End******************/


	/***************Menus Route Start ***************/
	Route::get('menus','AdminController@menus')->name('menus');
	Route::post('menus/post','AdminController@menus_post')->name('menus_post');
	Route::get('menus/edit/{id}','AdminController@menus_edit')->name('menus_edit');
	Route::post('menus/update/{id}','AdminController@menus_update')->name('menus_update');
	Route::get('menus/view/{id}','AdminController@menus_view')->name('menus_view');
	Route::get('menus/delete/{id}','AdminController@menus_delete')->name('menus_delete');

	Route::get('menus/items/{id}','AdminController@menus_items')->name('menus_items');
	Route::post('menus/items/post','AdminController@menus_items_post')->name('menus_items_post');
	Route::get('menus/items/list/{id}','AdminController@menus_items_list')->name('menus_items_list');
	Route::get('menus/items/edit/{id}','AdminController@menus_items_edit')->name('menus_items_edit');
	Route::post('menus/items/update/{id}','AdminController@menus_items_update')->name('menus_items_update');
	Route::post('menus/items/serialized','AdminController@menus_items_serialized')->name('menus_items_serialized');
	Route::get('menus/items/subitems/{id}','AdminController@menus_items_subitems')->name('menus_items_subitems');
	Route::post('menus/items/subitems/post/{id}','AdminController@menus_items_subitems_post')->name('menus_items_subitems_post');
	Route::get('menus/items/iconimg/{id}','AdminController@menus_iconimg_delete')->name('menus_iconimg_delete');
	Route::get('menus/items/delete/{id}','AdminController@menus_items_delete')->name('menus_items_delete');
	/***************Menus Route End ***************/


	/*****************Users Route Start******************/
	Route::get('/users','AdminController@users_admin')->name('users_admin');
	Route::get('/users/new','AdminController@users_admin_new')->name('users_admin_new');
	Route::post('/users/post','AdminController@users_admin_post')->name('users_admin_post');
	Route::get('/users/view/{id}','AdminController@users_admin_view')->name('users_admin_view');
	Route::post('users/update/{id}','AdminController@users_admin_update')->name('users_admin_update');
	Route::post('users/password-change/{id}','AdminController@users_password_change')->name('users_password_change');
	Route::get('/users/delete/{id}','AdminController@users_delete')->name('users_delete');


	Route::get('users/admin/roles','AdminController@users_roles')->name('users_roles');
	Route::get('users/admin/roles/new','AdminController@users_roles_new')->name('users_roles_new');
	Route::post('users/admin/roles/post','AdminController@users_roles_post')->name('users_roles_post');
	Route::get('users/admin/roles/edit/{id}','AdminController@users_roles_edit')->name('users_roles_edit');
	Route::post('users/admin/roles/update/{id}','AdminController@users_roles_update')->name('users_roles_update');

	/*****************Users Route End******************/



});
/***************Admin route Control End ***************/


/***************User route Control Start ***************/
Route::group(['prefix'=>'user', 'as'=>'user.','middleware'=>['auth','user']], function(){
	Route::get('dashboard','UserController@dashboard')->name('dashboard');
});
/***************User route Control End ***************/