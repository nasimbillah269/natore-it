<?php

namespace App\Http\Controllers;

use File;
use Auth;
use Session;
use Carbon\Carbon;
use App\User;
use App\Catagory;
use App\Permission;
use App\General;
use App\Service;
use App\Page;
use App\Media;
use App\Brand;
use App\Client;
use App\Post;
use App\Menu;
use App\MenuItem;
use App\post_catagory;
use App\slider;
use App\Review;
use App\SoftwareLead;
use App\SoftwareTab;
use Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Redirect,Response;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /***************Dashboard function Start ***************/

    public function dashboard(){
        $posts =Post::latest()->limit(10)->get();
          return view('admin.index',compact('posts'));
    }


    public function  my_profile(){
        $user =User::find(Auth::id());
        if(!$user){
        Session()->flash('error','You Are Not Found');
        return redirect()->back(); 
        }
        $permissions =Permission::get();
        return view('admin.users.my_profile',compact('user','permissions'));
      }

    /***************Dashboard function End ***************/


    /****************Setting function Start*******************/

    public function setting(){
    	$general =General::latest()->first();
        return view('admin.setting.general',compact('general'));
    }

    /* ---------- Mail Setting: SMTP + contact form receiver ---------- */
    public function mail_setting(){
        $general = General::latest()->first();
        if(!$general){
            Session::flash('error','General Setting Data Not Found');
            return redirect()->route('admin.dashboard');
        }
        return view('admin.setting.mail', compact('general'));
    }

    public function mail_setting_update(Request $r){
        $general = General::latest()->first();
        if(!$general){
            Session::flash('error','General Setting Data Not Found');
            return redirect()->back();
        }
        $data = $r->validate([
            'contact_mail'      => 'required|email|max:191',
            'mail_from_address' => 'nullable|email|max:191',
            'mail_from_name'    => 'nullable|string|max:191',
            'mail_driver'       => 'required|in:smtp,sendmail,log',
            'mail_host'         => 'nullable|required_if:mail_driver,smtp|string|max:191',
            'mail_port'         => 'nullable|required_if:mail_driver,smtp|integer|between:1,65535',
            'mail_encryption'   => 'nullable|in:tls,ssl',
            'mail_username'     => 'nullable|string|max:191',
            'mail_password'     => 'nullable|string|max:191',
        ], [
            'contact_mail.required' => 'Contact form messages need a receiving email address.',
            'mail_host.required_if' => 'Mail Host is required for SMTP.',
            'mail_port.required_if' => 'Mail Port is required for SMTP.',
        ]);

        // blank password = keep the saved one
        if (!empty($data['mail_password'])) {
            $general->mail_password = \Illuminate\Support\Facades\Crypt::encryptString($data['mail_password']);
        }
        unset($data['mail_password']);
        $general->forceFill($data);
        $general->mail_status = $r->boolean('mail_status');
        $general->save();

        Session::flash('success','Mail Setting Updated Successfully');
        return redirect()->back();
    }

    /** Sends a test mail to the contact address with the saved settings. */
    public function mail_setting_test(){
        $general = General::latest()->first();
        if(!$general){
            Session::flash('error','General Setting Data Not Found');
            return redirect()->back();
        }
        $to = $general->contactRecipient();
        $from = $general->applyMailConfig();
        try {
            \Mail::raw("This is a test mail from ".url('/')." Mail Setting.\n\nIf you got this, contact form messages will reach this inbox.", function ($m) use ($to, $from) {
                $m->to($to)->from($from['address'], $from['name'])->subject('Test Mail - Natore-IT Mail Setting');
            });
        } catch (\Throwable $e) {
            \Log::error('Mail setting test failed: '.$e->getMessage());
            Session::flash('error','Test mail failed: '.\Illuminate\Support\Str::limit($e->getMessage(), 250));
            return redirect()->back();
        }
        Session::flash('success','Test mail sent to '.$to.($general->mail_status ? '' : ' (Mail Setting is not Active, so .env SMTP was used)').'. Check the inbox and spam folder.');
        return redirect()->back();
    }

    public function setting_update(Request $r){
        $general =General::latest()->first();
        if(!$general){
            Session::flash('error','General Setting Data Not Found');
            return redirect()->back();
        }

        $check = $this->validate($r,[
            'name' => 'nullable|max:100',
            'subtitle' => 'nullable|max:200',
            'meta_key' => 'nullable',
            'meta_dsc' => 'nullable|max:1000',
            'facebook_link' => 'nullable|max:300',
            'twitter_link' => 'nullable|max:300',
            'instagram_link' => 'nullable|max:300',
            'linkdin_link' => 'nullable|max:300',
            'youtube_link' => 'nullable|max:300',
            'mobile' => 'nullable|max:200',
            'email' => 'nullable|max:200',
            'address' => 'nullable|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if(!$check){
        Session::flash('error','Opps! Someting is Worng.');
        return redirect()->back();
       }

        $general->name=$r->name;
        $general->subtitle=$r->subtitle;
        $general->meta_key=$r->meta_key;
        $general->meta_dsc=$r->meta_dsc;
        $general->facebook_link=$r->facebook_link;
        $general->twitter_link=$r->twitter_link;
        $general->instagram_link=$r->instagram_link;
        $general->linkdin_link=$r->linkdin_link;
        $general->youtube_link=$r->youtube_link;
        $general->address=$r->address;
        $general->mobile=$r->mobile;
        $general->email=$r->email;

        if($r->hasFile('logo')){
            if(File::exists(public_path('images/'.$general->logo))){
                File::delete(public_path('images/'.$general->logo));
            }
            $image =$r->file('logo');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $general->logo =$img;
        }
        if($r->hasFile('favicon')){
            if(File::exists(public_path('images/'.$general->favicon))){
                File::delete(public_path('images/'.$general->favicon));
            }
            $image =$r->file('favicon');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $general->favicon =$img;
        }
        $general->save();
        Session::flash('success','Your Are Successfully Done');
        return redirect()->back();
    }
	
	/****************Setting function End*******************/


  /*****************Slider function Start******************/
      public function slider(){
        $slider =slider::get();
      return view('admin.slider.slider',compact('slider'));
    }

    public function slider_create(Request $r){
        $check = $this->validate($r,[
            'title' => 'required|max:250',
            'subtitle' => 'required|max:250',
            'link' => 'required|max:500',
            'button_text' => 'required|max:191',
            'slider' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if(!$check){
        Session::flash('error','Image File Not Validated');
        return redirect()->back();
       }
        $slider =new slider();
        $slider->title =$r->title;
        $slider->subtitle =$r->subtitle;
        $slider->texts =$r->texts;
        $slider->link =$r->link;
        $slider->button_text =$r->button_text;
        if($r->hasFile('slider')){
            if(File::exists(public_path('images/'.$slider->image))){
                File::delete(public_path('images/'.$slider->image));
            }
            $image =$r->file('slider');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $slider->image =$img;
        }
        $slider->save();
        Session::flash('success','Your Are Successfully Done');
        return redirect()->back();
    }
    
    public function slider_edit($id){
        $slider=slider::find($id);
        if(!$slider){
        Session::flash('error','Slider Not Found');
        return redirect()->back();
        }
        return view('admin.slider.edit_slider',compact('slider'));
    }

    public function slider_update(Request $r,$id){
        $slider =slider::find($id);
        if(!$slider){
        Session::flash('error','Image File Not Validated');
        return redirect()->back();
       }
        if($r->slider){
            $check = $this->validate($r,[
                'title' => 'required|max:250',
                'subtitle' => 'required|max:250',
                'link' => 'required|max:500',
                'button_text' => 'required|max:191',
                'slider' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            if(!$check){
            Session::flash('error','Image File Not Validated');
            return redirect()->back();
           }
        }

        $slider->title =$r->title;
        $slider->subtitle =$r->subtitle;
        $slider->texts =$r->texts;
        $slider->link =$r->link;
        $slider->button_text =$r->button_text;
        if($r->hasFile('slider')){
            if(File::exists(public_path('images/'.$slider->image))){
                File::delete(public_path('images/'.$slider->image));
            }
            $image =$r->file('slider');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $slider->image =$img;
        }

        $slider->save();
        Session::flash('success','Your Are Successfully Done');
        return redirect()->back();
    }

    public function slider_delete($id){
        $slider =slider::find($id);
        if(!$slider){
        Session::flash('error','Slider Not Found');
        return redirect()->back();
       }
       if(File::exists(public_path('images/'.$slider->image))){
           File::delete(public_path('images/'.$slider->image));
       }
       $slider->delete();
       Session::flash('success','Your Are Successfully Done');
       return redirect()->back();
    }


  /*****************Slider function End******************/

  /***************Brands function Start *****************/ 
    public function brands(){
      $brands = Brand::get();
      return view('admin.brands.brands',compact('brands'));
      }

      public function brands_post(Request $r){
        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:brands',
            'link' => 'nullable|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

      if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       $brand =new Brand();
       $brand->name=$r->name;
       $brand->slug =Str::slug($r->name);
       $brand->description=$r->description;
       $brand->link=$r->link;
       if($r->hasFile('logo')){
            $image =$r->file('logo');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $brand->logo =$img;
        }
        if(isset($r->status)){
        $brand->status=true;
       }else{
        $brand->status=false;
       }
        if(isset($r->fetured)){
        $brand->fetured=true;
       }else{
        $brand->fetured=false;
       }
       $brand->save();

       Session()->flash('success','Your Are Successfully Done');
       return redirect()->back();

      }

      public function brands_edit($id){
        $brand =Brand::find($id);
        if(!$brand){
        Session()->flash('error','Brand Are Not Found');
        return redirect()->back(); 
        }

        return view('admin.brands.edit_brands',compact('brand'));
      }

      public function brands_update(Request $r, $id){
        $brand =Brand::find($id);
        if(!$brand){
        Session()->flash('error','Brand Are Not Found');
        return redirect()->back(); 
        }
        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:brands,name,'.$brand->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|max:500',
        ]);

        if(!$check){
          Session::flash('error','Image File Not validated');
          return redirect()->back();
         }
        $brand->name=$r->name;
       $brand->slug =Str::slug($r->name);
       $brand->description=$r->description;
       $brand->link=$r->link;
       if($r->hasFile('logo')){
        if(File::exists(public_path('images/'.$brand->logo))){
           File::delete(public_path('images/'.$brand->logo));
            }
            $image =$r->file('logo');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $brand->logo =$img;
        }
         if(isset($r->status)){
        $brand->status=true;
       }else{
        $brand->status=false;
       }
        if(isset($r->fetured)){
        $brand->fetured=true;
       }else{
        $brand->fetured=false;
       }
       $brand->save();

       Session()->flash('success','Your Are Successfully Done');
       return redirect()->route('admin.brands');
      }

      public function brands_delete($id){
         $brand =Brand::find($id);
        if(!$brand){
        Session()->flash('error','Brand Are Not Found');
        return redirect()->back(); 
        }
        if(File::exists(public_path('images/'.$brand->logo))){
           File::delete(public_path('images/'.$brand->logo));
            }
        $brand->delete();
        Session()->flash('success','Your Are Successfully Done');
       return redirect()->route('admin.brands');
      }

     /***************Brands function End *****************/

      /***************Clients function Start *****************/ 
    /*************** Software leads (phone numbers from the home page "View Details" popup) ***************/
    public function software_leads(){
      $leads = SoftwareLead::latest()->get();
      $stats = [
        'total' => $leads->count(),
        'today' => $leads->filter(function ($l) { return $l->created_at && $l->created_at->isToday(); })->count(),
      ];
      // lead count per software (tab title), biggest first
      $bySoftware = $leads->groupBy('software')->map->count()->sortDesc();
      return view('admin.leads.software_leads', compact('leads', 'stats', 'bySoftware'));
    }

    public function software_leads_delete($id){
      SoftwareLead::findOrFail($id)->delete();
      Session::flash('success', 'Lead deleted.');
      return redirect()->route('admin.software_leads');
    }
    /*************** Software tabs (home page "Our Software Solutions") ***************/
    public function software_tabs(){
      $tabs = SoftwareTab::orderBy('sort_order')->orderBy('id')->get();
      $general = General::latest()->first();
      return view('admin.software_tabs.software_tabs', compact('tabs', 'general'));
    }

    public function software_tabs_heading(Request $r){
      $r->validate([
        'soft_kicker'   => 'nullable|string|max:150',
        'soft_title'    => 'nullable|string|max:200',
        'soft_subtitle' => 'nullable|string|max:255',
      ]);
      $general = General::latest()->first();
      $general->soft_kicker = $r->soft_kicker;
      $general->soft_title = $r->soft_title;
      $general->soft_subtitle = $r->soft_subtitle;
      $general->save();
      Session()->flash('success', 'Section heading updated.');
      return redirect()->route('admin.software_tabs');
    }

    private function software_tab_rules($imageRequired){
      return [
        'title'        => 'required|string|max:100',
        'icon'         => 'nullable|string|max:60|regex:/^[a-z0-9\-]+$/',
        'image'        => ($imageRequired ? 'required' : 'nullable').'|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        'gallery'      => 'nullable|array|max:10',
        'gallery.*'    => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        'remove_gallery'   => 'nullable|array',
        'address_text' => 'nullable|string|max:150',
        'description'  => 'nullable|string|max:255',
        'button_text'  => 'nullable|string|max:50',
        'details_url'  => ['nullable', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
        'sort_order'   => 'nullable|integer|min:0|max:9999',
      ];
    }

    private function software_tab_fill(SoftwareTab $tab, Request $r){
      $tab->title = $r->title;
      $tab->icon = $r->icon ?: 'fa-cogs';
      $tab->address_text = $r->address_text;
      $tab->description = $r->description;
      $tab->button_text = $r->button_text ?: 'View Details';
      $tab->details_url = $r->details_url;
      $tab->sort_order = (int) $r->sort_order;
      $tab->ask_phone = $r->has('ask_phone');
      $tab->status = $r->has('status');
      if ($r->hasFile('image')) {
        // only delete images this page uploaded, never the original site images
        if ($tab->image && Str::startsWith($tab->image, 'images/software/') && File::exists(public_path($tab->image))) {
          File::delete(public_path($tab->image));
        }
        $image = $r->file('image');
        $name = time().'.'.uniqid().'.'.strtolower($image->getClientOriginalExtension());
        $image->move(public_path('images/software'), $name);
        $tab->image = 'images/software/'.$name;
      }
      // extra slider images: drop the ticked ones, then add new uploads
      $gallery = (array) ($tab->gallery ?: []);
      $remove = (array) $r->input('remove_gallery', []);
      foreach ($gallery as $k => $path) {
        if (in_array($path, $remove, true)) {
          if (Str::startsWith($path, 'images/software/') && File::exists(public_path($path))) File::delete(public_path($path));
          unset($gallery[$k]);
        }
      }
      foreach ((array) $r->file('gallery', []) as $file) {
        $name = time().'.'.uniqid().'.'.strtolower($file->getClientOriginalExtension());
        $file->move(public_path('images/software'), $name);
        $gallery[] = 'images/software/'.$name;
      }
      $tab->gallery = array_values($gallery) ?: null;
      $tab->save();
    }

    public function software_tabs_post(Request $r){
      $r->validate($this->software_tab_rules(true), ['details_url.regex' => 'Link must start with / (this site) or http(s)://']);
      $this->software_tab_fill(new SoftwareTab(), $r);
      Session()->flash('success', 'Tab added.');
      return redirect()->route('admin.software_tabs');
    }

    public function software_tabs_edit($id){
      $tab = SoftwareTab::findOrFail($id);
      return view('admin.software_tabs.edit_software_tab', compact('tab'));
    }

    public function software_tabs_update(Request $r, $id){
      $tab = SoftwareTab::findOrFail($id);
      $r->validate($this->software_tab_rules(false), ['details_url.regex' => 'Link must start with / (this site) or http(s)://']);
      $this->software_tab_fill($tab, $r);
      Session()->flash('success', 'Tab updated.');
      return redirect()->route('admin.software_tabs');
    }

    public function software_tabs_delete($id){
      $tab = SoftwareTab::findOrFail($id);
      if ($tab->image && Str::startsWith($tab->image, 'images/software/') && File::exists(public_path($tab->image))) {
        File::delete(public_path($tab->image));
      }
      foreach ((array) ($tab->gallery ?: []) as $path) {
        if (Str::startsWith($path, 'images/software/') && File::exists(public_path($path))) File::delete(public_path($path));
      }
      $tab->delete();
      Session()->flash('success', 'Tab deleted.');
      return redirect()->route('admin.software_tabs');
    }
    public function clients(){
      $clients = Client::get();
      return view('admin.clients.clients',compact('clients'));
      }

      public function clients_post(Request $r){
        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:clients',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

      if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       $client =new Client();
       $client->name=$r->name;
       $client->slug =Str::slug($r->name);
       $client->description=$r->description;
       if($r->hasFile('logo')){
            $image =$r->file('logo');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $client->logo =$img;
        }
        if(isset($r->status)){
        $client->status=true;
       }else{
        $client->status=false;
       }
        if(isset($r->fetured)){
        $client->fetured=true;
       }else{
        $client->fetured=false;
       }
       $client->save();

       Session()->flash('success','Your Are Successfully Done');
       return redirect()->back();

      }

      public function clients_edit($id){
        $client =Client::find($id);
        if(!$client){
        Session()->flash('error','Client Are Not Found');
        return redirect()->back(); 
        }

        return view('admin.clients.edit_clients',compact('client'));
      }

      public function clients_update(Request $r, $id){
        $client =Client::find($id);
        if(!$client){
        Session()->flash('error','Client Are Not Found');
        return redirect()->back(); 
        }
        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:clients,name,'.$client->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if(!$check){
          Session::flash('error','Image File Not validated');
          return redirect()->back();
         }
        $client->name=$r->name;
       $client->slug =Str::slug($r->name);
       $client->description=$r->description;
       if($r->hasFile('logo')){
        if(File::exists(public_path('images/'.$client->logo))){
           File::delete(public_path('images/'.$client->logo));
            }
            $image =$r->file('logo');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $client->logo =$img;
        }
         if(isset($r->status)){
        $client->status=true;
       }else{
        $client->status=false;
       }
        if(isset($r->fetured)){
        $client->fetured=true;
       }else{
        $client->fetured=false;
       }
       $client->save();

       Session()->flash('success','Your Are Successfully Done');
       return redirect()->route('admin.clients');
      }

      public function clients_delete($id){
         $client =client::find($id);
        if(!$client){
        Session()->flash('error','Brand Are Not Found');
        return redirect()->back(); 
        }
        if(File::exists(public_path('images/'.$client->logo))){
           File::delete(public_path('images/'.$client->logo));
            }
        $client->delete();
        Session()->flash('success','Your Are Successfully Done');
       return redirect()->route('admin.clients');
      }

     /***************Clients function End *****************/


  /***************Menus function Start ***************/
    public function menus(){
          $menus =Menu::get();
          return view('admin.menus.menus',compact('menus'));
    }

    public function menus_post(Request $r){
      $check = $r->validate([
            'name' => 'required|max:191',
            'location' => 'nullable|max:191',
        ]);

        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }
        if(isset($r->status)){
            $locate =Menu::where('location', $r->location)->get();
            if($locate->count() > 0){
                Session::flash('error',$r->location.' Already Use');
                return back();
            }
        }

        $menu =new Menu();
        $menu->name=$r->name;
        $menu->location=$r->location;
        if(isset($r->status)){
          $menu->status=true;
        }else{
          $menu->status=false;
        }
        $menu->author_id=Auth::id();
        $menu->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();
    }

    public function menus_edit($id){
      $menu =Menu::find($id);
    if(!$menu){
      Session()->flash('error','Menu Are Not Found');
      return redirect()->back(); 
      }
      return view('admin.menus.edit_menu',compact('menu'));
    }

    public function menus_update(Request $r, $id){
      $menu =Menu::find($id);
      if(!$menu){
        Session()->flash('error','Menu Are Not Found');
        return redirect()->back(); 
        }
      $check = $r->validate([
          'name' => 'required|max:191',
          'location' => 'nullable|max:191',
      ]);
      if(!$check){
          Session::flash('warning','Need To validatation');
          return back();
      }
      if(isset($r->status)){
            $locate =Menu::where('location', $r->location)->whereNotIn('id',[$id])->get();
            if($locate->count() > 0){
                Session::flash('error',$r->location.' Already Use');
                return back();
            }
        }
        $menu->name=$r->name;
        $menu->location=$r->location;
        if(isset($r->status)){
          $menu->status=true;
        }else{
          $menu->status=false;
        }
        $menu->author_id=Auth::id();
        $menu->save();
      Session::flash('success','Your Are Successfully Done :)');
      return redirect()->route('admin.menus');
    }

    public function menus_view($id){
      $menu =Menu::find($id);
      if(!$menu){
        Session()->flash('error','Menu Are Not Found');
        return redirect()->back(); 
        }
      $items =MenuItem::where('menu_id',$id)->where('menu_lavel_id',null)->orderBy('serialized', 'asc')->get();
      return view('admin.menus.view_menu',compact('menu','items'));
    }

    public function menus_delete($id){
       $menu =Menu::find($id);
      if(!$menu){
        Session()->flash('error','Menu Are Not Found');
        return redirect()->back(); 
        }
        $items = MenuItem::where('menu_id',$id)->get();
        foreach($items as $item){
            if(File::exists(public_path('images/catagory/'.$item->icon_image))){
                  File::delete(public_path('images/catagory/'.$item->icon_image));
                }
            $item->delete();
        }
        $menu->delete();
        Session()->flash('success','You Are Successfully Done:)');
        return redirect()->back();

    }

    public function menus_items($id){
      $menu =Menu::find($id);
      if(!$menu){
        Session()->flash('error','Menu Are Not Found');
        return redirect()->back(); 
        }
      $items =MenuItem::where('menu_id',$id)->where('menu_lavel_id',null)->orderBy('serialized', 'asc')->get();
      return view('admin.menus.menu_items',compact('menu','items'));
    }
    public function menus_items_post(Request $r){
        
        if($r->name || $r->catagory || $r->page){

            $check = $r->validate([
              'menu_id' => 'required|numeric',
              'name' => 'nullable|max:191',
              'link' => 'nullable|max:300',
              'catagory.*' => 'required|numeric',
              'page.*' => 'required|numeric',
            ]);

            if(!$check){
                Session::flash('warning','Need To validatation');
                return back();
            }

        }else{
            Session::flash('warning','Need To validatation');
            return back();
        }

        if($r->name){
        $items =new  MenuItem();
        $items->menu_id=$r->menu_id;
        $items->name=$r->name;
        $items->link=$r->link;
        $items->save();
        }

        if($r->page){
            for ($i =0; $i < count($r->page); $i++){
            $items =new  MenuItem();
            $items->menu_id=$r->menu_id;
            if($id=Page::find($r->page[$i])){
                    $items->name=$id->name;
                    $items->link=route('pageview',$id->slug);
                  }
            $items->item_type=1;
            $items->save();
          }
        }

        if($r->catagory){
            for ($i =0; $i < count($r->catagory); $i++){
            $items =new  MenuItem();
            $items->menu_id=$r->menu_id;
            if($id=Catagory::find($r->catagory[$i])){
                    $items->name=$id->name;
                    $items->link=route('catagoryview',$id->slug);
                  }
            $items->item_type=2;
            $items->save();
          }
        }


    Session()->flash('success','You Are Successfully Done:)');
    return redirect()->back(); 

    }

    public function menus_items_list($id){
      if($id==1){
        $ddd=Page::where('status',true)->get();
      }elseif($id==2){
        $ddd=catagory::where('status',true)->where('type',1)->get();
      }else{
        $ddd=array();
        $ddd=['1'];
      }
      $new= view('admin.menus.items_list',compact('ddd'))->render();
      return response::json($new);
    }

    public function menus_items_edit($id){
      $item =MenuItem::find($id);
      if(!$item){
        Session()->flash('error','Menu Item Are Not Found');
        return redirect()->route('admin.menus'); 
        }
      return view('admin.menus.edit_items',compact('item'));
    }

    public function menus_items_update(Request $r, $id){
        $item =MenuItem::find($id);
        if(!$item){
          Session()->flash('error','Menu Item Are Not Found');
          return redirect()->route('admin.menus'); 
          }
        $check = $r->validate([
          'name' => 'required|max:191',
          'link' => 'required|max:300',
          'icon' => 'nullable|max:191',
          'icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }
        $item->name=$r->name;
        $item->link=$r->link;
        $item->icon=$r->icon;
        if($r->hasFile('icon_image')){
            if(File::exists(public_path('images/catagory/'.$item->icon_image))){
              File::delete(public_path('images/catagory/'.$item->icon_image));
            }
            $image =$r->file('icon_image');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/catagory/"), $img);
            $item->icon_image =$img;
          }
        if(isset($r->target)){
            $item->target =true;
        }else{
            $item->target =false;
        }
        $item->save();

      Session()->flash('success','You Are Successfully Done:)');
      return redirect()->back();
    }

    public function menus_iconimg_delete($id){
         $item =MenuItem::find($id);
        if(!$item){
          Session()->flash('error','Menu Item Are Not Found');
          return redirect()->route('admin.menus'); 
          }
           if(File::exists(public_path('images/catagory/'.$item->icon_image))){
              File::delete(public_path('images/catagory/'.$item->icon_image));
            }
        $item->icon_image=null;
        $item->save();
        Session()->flash('success','You Are Successfully Done:)');
      return redirect()->back();
    }

    public function menus_items_serialized(Request $r){

      $check = $r->validate([
          'id.*' => 'required|numeric',
        ]);
        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }

      for ($i =0; $i < count($r->id); $i++){
            if($item =MenuItem::find($r->id[$i])){
               $item->serialized=$i;
               $item->save();
            }
      }
      Session()->flash('success','You Are Successfully Done:)');
      return redirect()->back();
    }

    public function menus_items_subitems($id){
      $item =MenuItem::find($id);
      if(!$item){
      Session()->flash('error','Menu Item Are Not Found');
      return redirect()->route('admin.menus'); 
      }
      $items =MenuItem::where('menu_id',$item->menu_id)->where('menu_lavel_id',$id)->orderBy('serialized', 'asc')->get();
      return view('admin.menus.sub_items',compact('item','items'));
    }

    public function menus_items_subitems_post(Request $r,$id){
        $item =MenuItem::find($id);
        if(!$item){
            Session()->flash('error','Menu Item Are Not Found');
            return redirect()->route('admin.menus'); 
            }

        if($r->name==null&&$r->page==null&&$r->catagory==null){
            Session::flash('warning','Need To validatation');
            return back();
        }else{
            $check = $r->validate([
          'name' => 'nullable|max:191',
          'link' => 'nullable|max:300',
            ]);
            if(!$check){
                Session::flash('warning','Need To validatation');
                return back();
            }
        }

        if(!$r->name==null){
        $items =new  MenuItem();
        $items->menu_id=$item->menu_id;
        $items->menu_lavel_id=$item->id;
        $items->name=$r->name;
        $items->link=$r->link;
        $items->save();
        }
        if(isset($r->page)){
            for ($i =0; $i < count($r->page); $i++){
                $items =new  MenuItem();
                $items->menu_id=$item->menu_id;
                $items->menu_lavel_id=$item->id;
                if($id=Page::find($r->page[$i])){
                    $items->name=$id->name;
                    $items->link=route('pageview',$id->slug);
                  }
                $items->item_type=1;
                $items->save();
            }
        }
        if(isset($r->catagory)){
            for ($i =0; $i < count($r->catagory); $i++){
                $items =new  MenuItem();
                $items->menu_id=$item->menu_id;
                $items->menu_lavel_id=$item->id;
                if($id=Catagory::find($r->catagory[$i])){
                    $items->name=$id->name;
                    $items->link=route('catagoryview',$id->slug);
                  }
                $items->item_type=2;
                $items->save();
            }
        }

    Session()->flash('success','You Are Successfully Done:)');
    return redirect()->back();
    }
    public function menus_items_delete($id){
      $item =MenuItem::find($id);
      if(!$item){
      Session()->flash('error','Menu Item Are Not Found');
      return redirect()->route('admin.menus'); 
      }
      
      $subitems=MenuItem::where('menu_lavel_id',$item->id)->get();
      foreach($subitems as $subitem){
        $subitem->menu_lavel_id=$item->menu_lavel_id;
        $subitem->save();
      }
      
      if(File::exists(public_path('images/catagory/'.$item->icon_image))){
              File::delete(public_path('images/catagory/'.$item->icon_image));
            }
      $item->delete();
      Session()->flash('success','You Are Successfully Done:)');
      return redirect()->back();
    }
    /***************Menus function End *****************/
    
    /***************PortFolio function Start *****************/
    public function portfolio(){
        $portfolios =Media::latest()->where('type',1)->paginate(10);
        $categories =Catagory::latest()->where('type',0)->get();
        return View('admin.portfolio.portfolio',compact('portfolios','categories'));
    }
    
    public function categoryPortfolioAction(Request $r,$action,$id=null){
        
        if($action=='create'){
            $check = $this->validate($r,[
                'name' => 'nullable|max:100',
            ]);
            
            $ctg =new Catagory();
            $ctg->name=$r->name;
            $ctg->status=true;
            $ctg->type=0;
            $ctg->save();
            
            $slug =Str::slug($ctg->name);
           if($slug==null){
            $ctg->slug=$ctg->id;
           }else{
            if(Catagory::where('type',0)->where('slug',$slug)->where('id','<>',$ctg->id)->count() >0){
            $ctg->slug=$slug.'-'.$ctg->id;
            }else{
            $ctg->slug=$slug;
            }
           }
           $ctg->save();
           
            Session::flash('success','Your Are Successfully Done');
            return redirect()->back();
            
        }
        
        if($action=='update'){
            
            if(isset($r->deleted)){
                for($i=0;$i < count($r->deleted);$i++){
                     $data =Catagory::where('type',0)->find($r->dataIds[$i]);
                    if($data){
                        $data->delete();
                    }
                }
            }
            
            if(isset($r->dataIds)){
                for($i=0;$i < count($r->dataIds);$i++){
                    $data =Catagory::where('type',0)->find($r->dataIds[$i]);
                    if($data){
                        $data->name=$r->name[$i];
                        $data->created_at=$r->created_at[$i]?:Carbon::now();
                        $data->status=$r->status[$i];
                        
                        $slug =Str::slug($data->name);
                       if($slug==null){
                        $data->slug=$data->id;
                       }else{
                        if(Catagory::where('type',0)->where('slug',$slug)->where('id','<>',$data->id)->count() >0){
                        $data->slug=$slug.'-'.$data->id;
                        }else{
                        $data->slug=$slug;
                        }
                       }
                        $data->save();
                    }
                }
            }
            
            Session::flash('success','Your Are Successfully Done');
            return redirect()->back();
        }
        
        $portfolios =Catagory::latest()->where('type',0)->get();
        return View('admin.portfolio.portfolio',compact('portfolios'));
    }
    
    public function portfolio_add(Request $r){
        
        
        $portfolio = Media::where('status','temp')->where('addedby_id',Auth::id())->first();
        if(!$portfolio){
            $portfolio =new Media();
            $portfolio->status ='temp';
            $portfolio->addedby_id =Auth::id();
        }
        $portfolio->type=1;
        $portfolio->created_at=Carbon::now();
        $portfolio->save();
        
   
        return redirect()->route('admin.portfolio_image_edit',$portfolio->id);
        
        
    }
    
    public function portfolio_edit($id){
        $portfolio =Catagory::find($id);
        if(!$portfolio){
          Session()->flash('error','Portfolio Are Not Found');
          return redirect()->route('admin.portfolio'); 
          }
        $images =Media::latest()->where('type',1)->where('ctg_id',$id)->paginate(25);
        return View('admin.portfolio.edit_portfolio',compact('portfolio','images'));
    }
    
    public function portfolio_image_edit($id){
        $image =Media::find($id);
        if(!$image){
          Session()->flash('error','Image Are Not Found');
          return redirect()->back(); 
          }
        
        $categories =Catagory::where('type',0)->get();
        return view('admin.portfolio.update_image',compact('image','categories'));
    }
    
    public function portfolio_update(Request $r,$id){
        $image =Media::find($id);
        if(!$image){
          Session()->flash('error','Image Are Not Found');
          return redirect()->back(); 
          }
        $check = $this->validate($r,[
            'title' => 'nullable|max:191',
            'link' => 'nullable|max:191',
            'catagoryid.*' => 'required|numeric',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf,docx,webp|max:2048',
          ]);
    
          if(!$check){
          Session()->flash('error','Please Input Right Value');
          return redirect()->back();
          }
          
        if($r->catagoryid){
            
           $image->portfolioCtgs()->whereNotIn('catagory_id',$r->catagoryid)->delete();
            
           for ($i=0; $i < count($r->catagoryid); $i++) {
             $ctg =new post_catagory();
             $ctg->post_id=$image->id;
             $ctg->catagory_id=$r->catagoryid[$i];
             $ctg->shorting=$i;
             $ctg->type=1;
             $ctg->save();
           }
           
       }else{
            $image->portfolioCtgs()->delete();   
       }
        
        //$image->ctg_id =$r->category;
        $image->link =$r->link;
        $image->title =$r->title;
        $image->created_at =$r->created_at?:carbon::now();
        $image->status =$r->status?:'inactive';
       if($r->hasFile('image')){
        if(File::exists(public_path('images/media/'.$image->image))){
           File::delete(public_path('images/media/'.$image->image));
            }
            $images =$r->file('image');
            $img =time().'.'.uniqid().'.'.$images->getClientOriginalExtension();
            $images->move(public_path("images/media"), $img);
            $image->image =$img;
        }
        $image->save();

          
    Session::flash('success','Your Are Successfully Done');
    return redirect()->back();
        
    }
    
    public function portfolio_image_delete($id){
         $image =Media::find($id);
        if(!$image){
          Session()->flash('error','Image Are Not Found');
          return redirect()->back(); 
          }
         if(File::exists(public_path('images/media/'.$image->image))){
           File::delete(public_path('images/media/'.$image->image));
            }
        
        $image->portfolioCtgs()->delete(); 
        
        $image->delete();
        
        Session::flash('success','Your Are Successfully Done');
        return redirect()->back();
        
    }
    
    /***************PortFolio function End *****************/

    /****************Services function Start*******************/
    public function services(){
        $services =Review::latest()->where('type',0)->paginate(500);
        return view('admin.services.services',compact('services'));
    }

    public function services_new(){
        return view('admin.services.services_new');
    }

    public function  services_add(Request $r){
        $check = $this->validate($r,[
            'title' => 'required|max:255',
            'name' => 'required|max:255',
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'seo_keyword' => 'nullable|max:300',
            'star' => 'required|numeric',
            'type' => 'required|numeric',
            'review_date' => 'required|max:255',
        ]);

      if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }

       $review =new Review();
       $review->title=$r->title;
       $review->name=$r->name;
       $review->content=$r->description;
       $review->star=$r->star;
       $review->type=$r->type;
       $review->review_date=$r->review_date;
       if(isset($r->fetured)){
        $review->fetured=true;
       }else{
        $review->fetured=false;
       }
       if(isset($r->status)){
        $review->status=true;
       }else{
        $review->status=false;
       }
       $review->author_id=Auth::id();
       $review->save();

       Session()->flash('success','Your Are Successfully Done');
       return redirect()->back();

    }

    public function services_edit($id){
        $service =Review::find($id);
        if(!$service){
        Session()->flash('error','Review Are Not Found');
        return redirect()->back(); 
        }

        return view('admin.services.services_edit',compact('service'));
    }

    public function services_udpate(Request $r,$id){
       $review =Review::find($id);
        if(!$review){
        Session()->flash('error','Review Are Not Found');
        return redirect()->Route('admin.services'); 
        }

       $check = $this->validate($r,[
            'title' => 'required|max:255',
            'name' => 'required|max:255',
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'seo_keyword' => 'nullable|max:300',
            'star' => 'required|numeric',
            'type' => 'required|numeric',
            'review_date' => 'required|max:255',
        ]);

      if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       
       $review->title=$r->title;
       $review->name=$r->name;
       $review->content=$r->description;
       $review->star=$r->star;
       $review->type=$r->type;
       $review->review_date=$r->review_date;
       if(isset($r->fetured)){
        $review->fetured=true;
       }else{
        $review->fetured=false;
       }
       if(isset($r->status)){
        $review->status=true;
       }else{
        $review->status=false;
       }
       $review->author_id=Auth::id();
       $review->save();
       
       Session()->flash('success','Your Are Successfully Done');
       return redirect()->back();
       
    }

    public function services_delete($id){
        $review =Review::find($id);
        if(!$review){
        Session()->flash('error','Review Are Not Found');
        return redirect()->back(); 
        }
        $review->delete();
        Session()->flash('success','Your Are Successfully Done');
        return redirect()->back();
    }
    

    
    public function services_alldelete(Request $r){
        
        $check = $this->validate($r,[
            'action' => 'required|numeric',
            'checkid.*'=>'required|numeric' 
        ]);
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }

       if(isset($r->checkid)){
            if($r->action==1){
               for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Review::find($r->checkid[$i]);
                   if($postid){
                    $postid->status=true;
                    $postid->save();
                   }
                 }
            }elseif($r->action==2){
                for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Review::find($r->checkid[$i]);
                   if($postid){
                    $postid->status=false;
                    $postid->save();
                   }
                 }
            }elseif($r->action==3){
                for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Review::find($r->checkid[$i]);
                   if($postid){
                      $postid->delete();
                   }
                 }
            }else{
                
            }
        }
        
        Session()->flash('success','Your Are Successfully Delete');
        return back();
    }
    
    
    /****************Services function End*******************/

    /****************Media function Start*******************/
    public function media(){
       $images =Media::latest()->get();
      return view('admin.setting.media',compact('images'));
    }
    public function media_post(Request $r){
        $check = $this->validate($r,[
          'title' => 'nullable|max:191',
          'gallery.*' => 'required|mimes:jpeg,png,jpg,gif,svg,pdf,docx|max:2048',
      ]);

      if(!$check){
      Session()->flash('error','Please Input Right Value');
      return redirect()->back();
      }
      

      $gallery=array();
      $files=$r->file('gallery');
        if($files){
            foreach($files as $file){
                $data =new Media();
                $data->title=$r->title;
                $img =time().'.'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move(public_path("images/media/"), $img);
                $data->image =$img;
                $data->save();
            }
        }
     Session::flash('success','Your Are Successfully Done');
    return redirect()->back();

    }

    public function media_delete($id){
        $media =Media::find($id);
        if(!$media){
        Session::flash('error','Media Are Not Found');
        return redirect()->back();
       }

       if(File::exists(public_path('images/media/'.$media->image))){
            File::delete(public_path('images/media/'.$media->image));
        }
        $media->delete();
        
       Session::flash('success','Your Are Successfully Done');
       return redirect()->back();

    }
    /****************Media function End*******************/


    /****************Pages function Start*******************/
    public function  pages(){
        $pages =Post::latest()->where('type',1)->get();
        return view('admin.pages.pages',compact('pages'));
      }

    public function  pages_new(){
        return view('admin.pages.pages_new');
      }

    public function  pages_add(Request $r){
        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:pages',
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'seo_keyword' => 'nullable|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

      if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
        
        
       $page =new Post();
       $page->name=$r->name;
       $page->excerpt=$r->excerpt;
       $page->description=$r->description;
       $page->seo_title=$r->seo_title;
       $page->seo_desc=$r->seo_desc;
       $page->seo_keyword=$r->seo_keyword;
       if($r->hasFile('banner')){
            $image =$r->file('banner');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $page->banner =$img;
        }
        if($r->hasFile('image')){
            $image =$r->file('image');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $page->image =$img;
        }
       if(isset($r->status)){
        $page->status=true;
       }else{
        $page->status=false;
       }
       if(isset($r->fetured)){
        $page->fetured=true;
       }else{
        $page->fetured=false;
       }
       $page->type=1;
       $page->author_id=Auth::id();
       $page->save();
       $slug =Str::slug($r->name);
       if($slug==null){
        $page->slug=$page->id;
       }else{
        if(Post::where('type',1)->where('slug',$slug)->count() >0){
        $page->slug=$slug.'-'.$page->id;
        }else{
        $page->slug=$slug;
        }
       }
      $page->save();
      
       $slug =Str::slug($r->name);
       if($slug==null){
        $page->slug=$page->id;
       }else{
        $page->slug=$slug;  
       }
       $page->save();

       Session()->flash('success','Your Are Successfully Done');
        return redirect()->back();

    }

    public function pages_edit($id){
       $page =Page::find($id);
        if(!$page){
        Session()->flash('error','Page Are Not Found');
        return redirect()->back(); 
        }

        return view('admin.pages.pages_edit',compact('page'));
    }

    public function pages_update(Request $r,$id){
       $page =Page::find($id);
        if(!$page){
        Session()->flash('error','Page Are Not Found');
        return redirect()->back(); 
        }

        $check = $this->validate($r,[
            'name' => 'required|max:191|unique:pages,name,'.$page->id,
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'seo_keyword' => 'nullable|max:300',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       $page->name=$r->name;
       $page->description=$r->description;
       $page->seo_title=$r->seo_title;
       $page->seo_desc=$r->seo_desc;
       $page->seo_keyword=$r->seo_keyword;
       if($r->hasFile('banner')){
        if(File::exists(public_path('images/'.$page->banner))){
           File::delete(public_path('images/'.$page->banner));
            }
            $image =$r->file('banner');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/"), $img);
            $page->banner =$img;
        }
       if(isset($r->status)){
        $page->status=true;
       }else{
        $page->status=false;
       }
       $page->author_id=Auth::id();
       $page->save();
       $slug =Str::slug($r->name);
       if($slug==null){
        $page->slug=$page->id;
       }else{
        $page->slug=$slug;
        $page->save();
       }
       Session()->flash('success','Your Are Successfully Done');
       return redirect()->route('admin.pages_edit',$page->id);
    }



    public function pages_delete($id){
        $page =Page::find($id);
        if(!$page){
        Session()->flash('error','Page Are Not Found');
        return redirect()->back(); 
        }

        if($page->id==1 | $page->id==2){
        Session()->flash('error','Page Are Not Delete!!');
        return redirect()->back(); 
        }

        if(File::exists(public_path('images/'.$page->banner))){
           File::delete(public_path('images/'.$page->banner));
            }

        $page->delete();
        Session()->flash('success','Your Are Successfully Done');
        return redirect()->back();
    }


    /****************Pages function End*******************/


    /****************Posts function Start*******************/
    public function  posts(){
      $posts =Post::latest()->where('type',0)->paginate(500);
      
        // foreach($posts as $post){
        //     if(File::exists(public_path('images/post/'.$post->banner))){
        //       File::delete(public_path('images/post/'.$post->banner));
        //         }
        //     post_catagory::where('post_id',$post->id)->delete();
        //     $post->delete();
        //}
        

        return view('admin.posts.posts',compact('posts'));
      }
    public function  posts_new(){
        $catagories =Catagory::where('status',true)->where('parent_id',null)->where('type',2)->get();
        return view('admin.posts.posts_new',compact('catagories'));
      }

    public function  posts_add(Request $r){
        $check = $this->validate($r,[
            'name' => 'required|max:191',
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'catagoryid.*' => 'nullable|numeric',
            'seo_keyword' => 'nullable|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       
       $post =new Post();
       $post->name=$r->name;
       $post->excerpt=$r->excerpt;
       $post->description=$r->description;
       $post->seo_title=$r->seo_title;
       $post->seo_desc=$r->seo_desc;
       $post->seo_keyword=$r->seo_keyword;
       if($r->hasFile('image')){
            $image =$r->file('image');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/post/"), $img);
            $post->image =$img;
        }
        if($r->hasFile('banner')){
            $image =$r->file('banner');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/post/"), $img);
            $post->banner =$img;
        }
       if(isset($r->status)){
        $post->status=true;
       }else{
        $post->status=false;
       }
       if(isset($r->fetueed)){
        $post->fetured=true;
       }else{
        $post->fetured=false;
       }
       $post->type=0;
       $post->author_id=Auth::id();
       $post->save();
       $slug =Str::slug($r->name);
       if($slug==null){
        $post->slug=$post->id;
       }else{
        if(Post::where('type',0)->where('slug',$slug)->count() >0){
        $post->slug=$slug.'-'.$post->id;
        }else{
        $post->slug=$slug;
        }
       }
      $post->save();
       if($r->catagoryid){
           for ($i=0; $i < count($r->catagoryid); $i++) { 
             $ctg =new post_catagory();
             $ctg->post_id=$post->id;
             $ctg->catagory_id=$r->catagoryid[$i];
             $ctg->shorting=$i;
             $ctg->save();
           }
       }
       
        Session()->flash('success','Your Are Successfully Done');
        return redirect()->back();
      }

    public function posts_edit($id){
      $post =Post::find($id);
      if(!$post){
        Session()->flash('error','Post Are Not Found');
        return redirect()->back(); 
        }
      $postctgs=post_catagory::where('post_id',$id)->get();
      $catagories =catagory::where('status',true)->where('parent_id',null)->where('type',2)->get();
      return view('admin.posts.posts_edit',compact('catagories','post','postctgs'));
    }

    public function posts_update(Request $r,$id){
       $post =Post::find($id);
      if(!$post){
        Session()->flash('error','Post Are Not Found');
        return redirect()->back(); 
        }
        $check = $this->validate($r,[
            'name' => 'required|max:191',
            'seo_title' => 'nullable|max:191',
            'seo_desc' => 'nullable|max:191',
            'catagoryid.*' => 'nullable|numeric',
            'seo_keyword' => 'nullable|max:300',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }
       
       $post->name=$r->name;
       $post->excerpt=$r->excerpt;
       $post->description=$r->description;
       $post->seo_title=$r->seo_title;
       $post->seo_desc=$r->seo_desc;
       $post->seo_keyword=$r->seo_keyword;
       if($r->hasFile('image')){
        if(File::exists(public_path('images/post/'.$post->image))){
           File::delete(public_path('images/post/'.$post->image));
            }
            $image =$r->file('image');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/post/"), $img);
            $post->image =$img;
        }
        if($r->hasFile('banner')){
        if(File::exists(public_path('images/post/'.$post->banner))){
           File::delete(public_path('images/post/'.$post->banner));
            }
            $image =$r->file('banner');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/post/"), $img);
            $post->banner =$img;
        }
       if(isset($r->status)){
        $post->status=true;
       }else{
        $post->status=false;
       }
       if(isset($r->fetured)){
        $post->fetured=true;
       }else{
        $post->fetured=false;
       }
       $post->author_id=Auth::id();
       $post->save();
       $slug =Str::slug($r->name);
       if($slug==null){
        $post->slug=$post->id;
       }else{
        if(Post::where('type',0)->where('slug',$slug)->whereNotIn('id',[$post->id])->count() >0){
        $post->slug=$slug.'-'.$post->id;
        }else{
        $post->slug=$slug;
        }
       }
       $post->save();
       
       post_catagory::where('post_id',$post->id)->delete();
       if($r->catagoryid){
          for ($i=0; $i < count($r->catagoryid); $i++) {
              $ctg =new post_catagory();
              $ctg->post_id=$post->id;
              $ctg->catagory_id=$r->catagoryid[$i];
              $ctg->shorting=$i;
              $ctg->save();
         }
       }
      Session()->flash('success','Your Are Successfully Done');
      return redirect()->route('admin.posts_edit',$post->id);
      
    }

    public function posts_image_delete($id){
       $post =Post::find($id);
      if(!$post){
        Session()->flash('error','Post Are Not Found');
        return redirect()->back(); 
        }
      if(File::exists(public_path('images/post/'.$post->image))){
           File::delete(public_path('images/post/'.$post->image));
            }
      $post->image=null;
      $post->save();
      Session()->flash('success','Your Are Successfully Done');
      return redirect()->route('admin.posts_edit',$post->id);
    }

    public function posts_banner_delete($id){
       $post =Post::find($id);
      if(!$post){
        Session()->flash('error','Post Are Not Found');
        return redirect()->back(); 
        }
      if(File::exists(public_path('images/post/'.$post->banner))){
           File::delete(public_path('images/post/'.$post->banner));
            }
      $post->banner=null;
      $post->save();
      Session()->flash('success','Your Are Successfully Done');
      return redirect()->route('admin.posts_edit',$post->id);
    }

    public function posts_delete($id){
      $post =Post::find($id);
      if(!$post){
        Session()->flash('error','Post Are Not Found');
        return redirect()->back(); 
        }
      if(File::exists(public_path('images/post/'.$post->banner))){
           File::delete(public_path('images/post/'.$post->banner));
            }
      post_catagory::where('post_id',$post->id)->delete();
      $post->delete();
      Session()->flash('success','Your Are Successfully Done');
      return redirect()->back();

    }


    public function posts_alldelete(Request $r){
        $check = $this->validate($r,[
            'action' => 'required|numeric',
            'checkid.*'=>'required|numeric' 
        ]);
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }

       if(isset($r->checkid)){
            if($r->action==1){
               for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Post::find($r->checkid[$i]);
                   if($postid){
                    $postid->status=true;
                    $postid->save();
                   }
                 }
            }elseif($r->action==2){
                for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Post::find($r->checkid[$i]);
                   if($postid){
                    $postid->status=false;
                    $postid->save();
                   }
                 }
            }elseif($r->action==3){
                for ($i =0; $i < count($r->checkid); $i++){
                   $postid=Post::find($r->checkid[$i]);
                   if($postid){
                    if(File::exists(public_path('images/post/'.$postid->image))){
                       File::delete(public_path('images/post/'.$postid->image));
                        }
                      if(File::exists(public_path('images/post/'.$postid->banner))){
                       File::delete(public_path('images/post/'.$postid->banner));
                        }
                      post_catagory::where('post_id',$postid->id)->delete();
                      $postid->delete();
                   }
                 }
            }else{
            }
        }
        Session()->flash('success','Your Are Successfully Delete');
        return back();
    }


    public function posts_categories(){
      $catagoies =Catagory::where('type',2)->latest()->get();
      return view('admin.posts.categories',compact('catagoies'));
    }

    public function posts_categories_add(){
      return view('admin.posts.add_category');
    }

    public function posts_categories_edit($id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Category Are Not Found');
      return redirect()->back();
      }
      return view('admin.posts.edit_category',compact('catagory'));
    }

    public function posts_tags(){
      $tags =Catagory::where('type',3)->latest()->get();
      return view('admin.posts.tags',compact('tags'));
    }

    public function posts_tags_add(){
      return view('admin.posts.add_tags');
    }

    public function posts_tags_post(Request $r){
      $check = $this->validate($r,[
            'type' => 'required|numeric',
            'name' => 'required|max:191',
            'slug' => 'nullable|max:191',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }
      $catagory =new Catagory();
      $catagory->name=$r->name;
      $catagory->description=$r->description;
      if($r->hasFile('image')){
          $image =$r->file('image');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->image =$img;
      }
      if($r->hasFile('banner')){
          $image =$r->file('banner');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->banner =$img;
      }
      if(isset($r->status)){
        $catagory->status=true;
      }else{
        $catagory->status=false;
      }
      if(isset($r->fetured)){
        $catagory->fetured=true;
      }else{
        $catagory->fetured=false;
      }
      $catagory->type=$r->type;
      $catagory->author_id=Auth::id();
      $catagory->save();

      if($r->slug==null){
        $slug =Str::slug($r->name);
        if($slug==null){
          $catagory->slug=$catagory->id;
         }else{
          if(Catagory::where('type',$r->type)->where('slug',$slug)->count() >0){
          $catagory->slug=$slug.'-'.$catagory->id;
          }else{
          $catagory->slug=$slug;
          }
         }
      }else{
        $slug =Str::slug($r->slug);
        if($slug==null){
          $catagory->slug=$catagory->id;
         }else{
           if(Catagory::where('type',$r->type)->where('slug',$slug)->count() >0){
            $catagory->slug=$slug.'-'.$catagory->id;
            }else{
            $catagory->slug=$slug;
            } 
         }
      }
      $catagory->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();
    }

    public function posts_tags_edit($id){
      $tag=Catagory::find($id);
      if(!$tag){
      Session::flash('error','Tag Are Not Found');
      return redirect()->back();
      }
      return view('admin.posts.edit_tags',compact('tag'));
    }

    /****************Posts function End*******************/



    /****************Catagories function Start*******************/
    public function categories(){
          $catagoies =Catagory::where('type',0)->latest()->get();
          return view('admin.category.categories',compact('catagoies'));
    }

    public function categories_add(){
          return view('admin.category.add_category');
    }

    public function categories_post(Request $r){
      $check = $this->validate($r,[
            'type' => 'required|numeric',
            'name' => 'required|max:191',
            'slug' => 'nullable|max:191',
            'parent_id' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }
      $catagory =new Catagory();
      $catagory->name=$r->name;
      $catagory->parent_id=$r->parent_id;
      $catagory->description=$r->description;
      if($r->hasFile('image')){
          $image =$r->file('image');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->image =$img;
      }
      if($r->hasFile('banner')){
          $image =$r->file('banner');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->banner =$img;
      }
      if(isset($r->status)){
        $catagory->status=true;
      }else{
        $catagory->status=false;
      }
      if(isset($r->fetured)){
        $catagory->fetured=true;
      }else{
        $catagory->fetured=false;
      }
      $catagory->type=$r->type;
      $catagory->author_id=Auth::id();
      $catagory->save();

      if($r->slug==null){
        $slug =Str::slug($r->name);
        if($slug==null){
          $catagory->slug=$catagory->id;
         }else{
          if(Catagory::where('type',$r->type)->where('slug',$slug)->count() >0){
          $catagory->slug=$slug.'-'.$catagory->id;
          }else{
          $catagory->slug=$slug;
          }
         }
      }else{
        $slug =Str::slug($r->slug);
        if($slug==null){
          $catagory->slug=$catagory->id;
         }else{
           if(Catagory::where('type',$r->type)->where('slug',$slug)->count() >0){
            $catagory->slug=$slug.'-'.$catagory->id;
            }else{
            $catagory->slug=$slug;
            } 
         }
      }
      $catagory->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();
    }

    public function categories_edit($id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Category Are Not Found');
      return redirect()->back();
      }
      return view('admin.category.edit_category',compact('catagory'));
    }

    public function categories_imagedelete($id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Catagory Are Not Found');
      return redirect()->back();
      }
      if(File::exists(public_path('images/catagory/'.$catagory->image))){
              File::delete(public_path('images/catagory/'.$catagory->image));
          }
      $catagory->image=null;
      $catagory->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();
    }

    public function categories_bannerdelete($id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Catagory Are Not Found');
      return redirect()->back();
      }
      if(File::exists(public_path('images/catagory/'.$catagory->banner))){
              File::delete(public_path('images/catagory/'.$catagory->banner));
          }
      $catagory->banner=null;
      $catagory->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();
    }

    public function categories_update(Request $r,$id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Catagory Are Not Found');
      return redirect()->back();
      }
      $check = $this->validate($r,[
            'name' => 'required|max:191',
            'slug' => 'required|max:191|unique:catagories,slug,'.$catagory->id,
            'parent_id' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }
      $catagory->name=$r->name;
      $slug =Str::slug($r->slug);
      if($slug==null){
        $catagory->slug=$catagory->id;
       }else{
          $catagory->slug=$slug;
       }
      if($r->parent_id==$catagory->parent_id){}else{
        $catagory->parent_id=$r->parent_id;
       }
      $catagory->description=$r->description;
      if($r->hasFile('image')){
        if(File::exists(public_path('images/catagory/'.$catagory->image))){
              File::delete(public_path('images/catagory/'.$catagory->image));
          }
          $image =$r->file('image');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->image =$img;
      }
      if($r->hasFile('banner')){
        if(File::exists(public_path('images/catagory/'.$catagory->banner))){
              File::delete(public_path('images/catagory/'.$catagory->banner));
          }
          $image =$r->file('banner');
          $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
          $image->move(public_path("images/catagory/"), $img);
          $catagory->banner =$img;
      }
      if(isset($r->status)){
        $catagory->status=true;
      }else{
        $catagory->status=false;
      }
      if(isset($r->fetured)){
        $catagory->fetured=true;
      }else{
        $catagory->fetured=false;
      }
      $catagory->author_id=Auth::id();
      $catagory->save();
      Session::flash('success','Your Are Successfully Done :)');
      return back();

    }

    public function categories_delete($id){
      $catagory=Catagory::find($id);
      if(!$catagory){
      Session::flash('error','Catagory Are Not Found');
      return redirect()->back();
      }
      if(File::exists(public_path('images/catagory/'.$catagory->image))){
              File::delete(public_path('images/catagory/'.$catagory->image));
          }
      if(File::exists(public_path('images/catagory/'.$catagory->banner))){
              File::delete(public_path('images/catagory/'.$catagory->banner));
          }
      $parent =Catagory::where('parent_id',$catagory->id)->get();
      foreach($parent as $par){
        $par->parent_id=$catagory->parent_id;
        $par->save();
      }
      
      $images =Media::where('type',1)->where('ctg_id',$catagory->id)->get();
      
      foreach($images as $image){
        if(File::exists(public_path('images/media/'.$image->image))){
           File::delete(public_path('images/media/'.$image->image));
            }
        $image->delete();
      }
      
      $catagory->delete();
      Session::flash('success','Your Are Successfully Done :)');
      return back();

    }

    public function categories_alldelete(Request $r){
            $check = $this->validate($r,[
                'action' => 'required|numeric',
                'checkid.*'=>'required|numeric' 
            ]);
            if(!$check){
            Session::flash('error','Need To Validation');
            return redirect()->back();
           }

           if(isset($r->checkid)){
                if($r->action==1){
                   for ($i =0; $i < count($r->checkid); $i++){
                       $ctgd=catagory::find($r->checkid[$i]);
                       if($ctgd){
                        $ctgd->status=true;
                        $ctgd->save();
                       }
                     }
                }elseif($r->action==2){
                    for ($i =0; $i < count($r->checkid); $i++){
                       $ctgd=catagory::find($r->checkid[$i]);
                       if($ctgd){
                        $ctgd->status=false;
                        $ctgd->save();
                       }
                     }
                }elseif($r->action==3){
                    for ($i =0; $i < count($r->checkid); $i++){
                       $ctgd=catagory::find($r->checkid[$i]);
                       if($ctgd){
                        if(File::exists(public_path('images/catagory/'.$ctgd->image))){
                                  File::delete(public_path('images/catagory/'.$ctgd->image));
                              }
                          if(File::exists(public_path('images/catagory/'.$ctgd->banner))){
                                  File::delete(public_path('images/catagory/'.$ctgd->banner));
                              }
                          $parent =Catagory::where('parent_id',$ctgd->id)->get();
                          foreach($parent as $par){
                            $par->parent_id=$ctgd->parent_id;
                            $par->save();
                          }
                          $ctgd->delete();
                       }
                     }
                }else{
                }
            }
            Session()->flash('success','Your Are Successfully Delete');
            return back();
    }
    /****************Catagories function End*******************/



    /****************Users function End*******************/
     public function  users_admin(){
        $users =User::orderBy('serial','asc')->paginate(250);
        return view('admin.users.users',compact('users'));
      }

      public function users_admin_new(){
        $permissions =Permission::get();
         return view('admin.users.new_user',compact('permissions'));
      }

      public function users_admin_post(Request $r){
         $check = $r->validate([
            'name' => 'required|max:191|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|max:255',
            'permission_id' => 'required|numeric',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }
        $user=new user();
        $user->name=$r->name;
        $user->slug=Str::slug($r->name);
        $user->email=$r->email;
        $user->mobile=$r->mobile;
        $user->show_password=$r->password;
        $user->password=Hash::make($r->password);
        $user->permission_id=$r->permission_id;
        $user->role_id=1;
        $user->save();
        Session()->flash('success','Your Are Successfully Done');
        return redirect()->route('admin.users_admin');
      }
      
      public function  users_admin_view($id){
        $user =User::find($id);
        if(!$user){
        Session()->flash('error','This User Are Not Found');
        return redirect()->back(); 
        }
        $permissions =Permission::get();
        return view('admin.users.user_profile',compact('user','permissions'));
      }

      public function users_admin_update(Request $r,$id){
        $user =User::find($id);
        if(!$user){
        Session()->flash('error','This User Are Not Found');
        return redirect()->back(); 
        }
        
        $check = $r->validate([
            'name' => 'required|max:191|unique:users,name,'.$user->id,
            'email' => 'required|max:191|unique:users,email,'.$user->id,
            'mobile' => 'nullable|max:255',
            'designation' => 'nullable|max:191',
            'permission_id' => 'required|numeric',
            'serial' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',

        ]);

        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }

        $user->name =$r->name;
        $user->slug=Str::slug($r->name);
        $user->mobile =$r->mobile;
        $user->email =$r->email;
        $user->about =$r->about;
        $user->designation =$r->designation;
        $user->permission_id=$r->permission_id;
        $user->serial=$r->serial;
        if($r->hasFile('image')){
            if(File::exists(public_path('images/users/'.$user->image))){
                File::delete(public_path('images/users/'.$user->image));
            }
            $image =$r->file('image');
            $img =time().'.'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path("images/users"), $img);
            $user->image =$img;
        }
        if(isset($r->status)){
          $user->status=true;
         }else{
          $user->status=false;
         }
        $user->save();
        Session::flash('success','Your Are Successfully Done');
        return redirect()->back();

    }

      public function users_password_change(Request $r,$id){
        $user =User::find($id);
        if(!$user){
        Session()->flash('error','This User Are Not Found');
        return redirect()->back(); 
        }
        $check = $r->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        if(!$check){
            Session::flash('warning','Need To validatation');
            return back();
        }

        $user->show_password=$r->password;
        $user->password=Hash::make($r->password);
        $user->save();
        Session()->flash('success','Your Are Successfully Done');
        return redirect()->route('admin.users_admin_view',$user->id);

      }

      public function  users_delete($id){
        $user =User::find($id);
        
        if(!$user){
        Session()->flash('error','This User Are Not Found');
        return redirect()->back(); 
        }

        if(Auth::id() == $id){
        Session()->flash('error','This User Are User You. Not Delete');
        return redirect()->back();
        }
     if(File::exists(public_path('images/users/'.$user->image))){
            File::delete(public_path('images/users/'.$user->image));
        }
        $user->delete();

        Session()->flash('success','Your Are Successfully Done');
        return redirect()->back();
      }


      public function users_roles(){
        $permissions =Permission::get();
        return view('admin.users.roles',compact('permissions'));
    }

    public function users_roles_new(){
          return view('admin.users.new_roles');
    }

    public function users_roles_post(Request $r){
          $check = $this->validate($r,[
            'name' => 'required|max:191',
        ]);
        
        if(!$check){
        Session::flash('error','Need To Validation');
        return redirect()->back();
       }


      $permission =new   Permission();
      $permission->name=$r->name;
      $permission->permission=json_encode($r->permission);
      $permission->save();

      Session::flash('success','You Are Successfully Done');
      return redirect()->route('admin.users_roles_edit',$permission->id);

    }

  public function users_roles_edit($id){
    $permission =Permission::find($id);
    if(!$permission){
      Session()->flash('error','This Role Are Not Found');
      return redirect()->back(); 
      }
    return view('admin.users.edit_roles',compact('permission'));
  }

  public function users_roles_update(Request $r, $id){
     $permission =Permission::find($id);
    if(!$permission){
      Session()->flash('error','This Role Are Not Found');
      return redirect()->back(); 
      }

    $check = $this->validate($r,[
          'name' => 'required|max:191',
      ]);

    if(!$check){
      Session::flash('error','Need To Validation');
      return redirect()->back();
     }
     if($permission->id ==1){}else{
      $permission->name=$r->name;
       $permission->permission=json_encode($r->permission);
      $permission->save();
    }
    Session::flash('success','You Are Successfully Done');
    return redirect()->back();

  }
    /****************Users function End*******************/


}
