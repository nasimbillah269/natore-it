<?php

namespace App\Http\Controllers;

use Cart;
use PDF;
use Mail;
use DB;
use App\Catagory;
use App\Page;
use App\Media;
use App\Post;
use App\Service;
use App\Review;
use App\SoftwareLead;
use App\SoftwareTab;
use App\post_catagory;
use App\User;
use Session;
use Artisan;
use Carbon\Carbon;
use App\Mail\NotifyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WelcomeController extends Controller
{
    public function index(){
      $products =Service::where('status',true)->where('fetured',true)->latest()->limit(6)->get();
      // Published customer reviews for the "What Our Clients Say" slider (featured first)
      $reviews =Review::where('type',0)->where('status',true)->orderBy('fetured','desc')->latest()->limit(8)->get();

        // home page software tabs (Admin > Software Tabs)
      $softTabs = SoftwareTab::active();
      return view('index',compact('products','reviews','softTabs'));
        
    }
    
    public function shared_hosting(){
        return view('welcome.hosting.shared_hosting');
    }
    
    public function reseller_hosting(){
        return view('welcome.hosting.reseller_hosting');
    }
    
    public function wordpress_hosting(){
        return view('welcome.hosting.wordpress_hosting');
    }

    
    public function ecommerce_hosting(){
        return view('welcome.hosting.ecommerce_hosting');
    }
    
    public function newspaper_hosting(){
        return view('welcome.hosting.newspaper_hosting');
    }
    
    
    public function master_reseller_hosting(){
        return view('welcome.hosting.master_reseller_hosting');
    }
    
    public function alpha_master_reseller_hosting(){
        return view('welcome.hosting.alpha_master_reseller_hosting');
    }
    
    
    public function web_design(){
        return view('welcome.web_design');
    }
    
    public function multiVendorEcommerce(){
        return view('welcome.multiVendorEcommerce');
    }
    
    public function posSoftware(){
        return view('welcome.posSoftware');
    }
    public function crmSoftware(){
        return view('welcome.crmSoftware');
    }
    public function erpSoftware(){
        return view('welcome.erpSoftware');
    }
    
    public function softwareSolution(){
        return view('welcome.softwareSolution');
    }
    
    public function ssl(){
        return view('welcome.ssl');
    }
    
    public function vps(){
        return view('welcome.vps');
    }    
    
    public function domain(){
        return view('welcome.domain');
    }
    
    public function seo(){
        return view('welcome.seo');
    }
    
    
    public function demo_hosting(){

        return view('welcome.demo_hosting');
    }
    
    
    public function about_us(){
        $users =User::where('serial','<>',null)->where('status',true)->orderBy('serial','asc')->paginate(250);
        return view('welcome.pages.about_us',compact('users'));
    }
    
    public function our_team($slug){
        $user =User::where('slug',$slug)->where('serial','<>',null)->where('status',true)->first();
        if(!$user){
        Session()->flash('error','You Are Not Found');
        return redirect()->back(); 
        }
        return  View('welcome.pages.our_team',compact('user'));
    }
    
    public function portfolio(){
        
        $ctgs =Catagory::latest()->where('type',0)->where('status',true)->get();
        $images =Media::latest()->where('type',1)->where('status','active')->paginate(60);
        return view('welcome.portfolio.portfolio',compact('ctgs','images'));
    }
    
    public function blog(){
        $posts =Post::latest()->where('type',0)->where('status',true)->where('fetured',false)->paginate(10);
        $fposts =Post::latest()->where('type',0)->where('status',true)->where('fetured',true)->limit(10)->get();
        $lposts =Post::latest()->where('type',0)->where('status',true)->limit(10)->get();
        $categories =Catagory::where('type',2)->get();
        
        return redirect()->away('https://blog.natoreit.com/')->send();
        
        return view('welcome.blog.blog',compact('posts','fposts','categories','lposts'));
    }
    
    public function blogSearch(Request $r){
        
        $check = $this->validate($r,[
            'search' => 'required|max:100',
        ]);
        
        if(!$check){
        return redirect()->back();
       }
        
        
        $posts =Post::latest()->where('type',0)->where('status',true)
        ->where('name','like',"%{$r->search}%")
        ->paginate(10);

        $fposts =Post::latest()->where('type',0)->where('status',true)->where('fetured',true)->limit(10)->get();
        $lposts =Post::latest()->where('type',0)->where('status',true)->limit(10)->get();
        $categories =Catagory::where('type',2)->get();
        
        return view('welcome.blog.blogSearch',compact('categories','lposts','fposts','posts'));
    }
    
    public function blog_view($slug){
        if($slug=="admin" | $slug=="Admin" | $slug=="ADMIN" | $slug=="login" | $slug=="Login" | $slug=="LOGIN" | $slug=="register"){
            return Redirect()->route('login');
        }else{
            $post =Post::where('slug',$slug)->first();
            $lposts =Post::latest()->where('type',0)->where('status',true)->limit(10)->get();
            $categories =Catagory::where('type',2)->get();
            if($post){
                return view('welcome.blog.blog_view',compact('post','categories','lposts'));
            }else{
                return abort('404');
            }
            
        }
        
    }
    
    public function blog_comment(Request $r){
        $check = $this->validate($r,[
            'website' => 'required|max:200',
            'email' => 'required|max:200',
            'comment' => 'required|max:1000',
            'name' => 'required|max:200',
        ]);
        
        if(!$check){
        Session::flash('error','Input are Not validated');
        return redirect()->back();
       }
       $today =Carbon::now();
       
       $m = $today->format('F');
       
       $d =$today->format('d');
       $y =$today->format('Y');
       
       $review =new Review();
       $review->website=$r->website;
       $review->name=$r->name;
       $review->content=$r->comment;
       $review->email=$r->email;
       $review->type=1;
       $review->review_date=$m.' '.$d.', '.$y;
       $review->fetured=false;
       $review->status=false;
       $review->author_id=0;
       $review->save();
       
       Session()->flash('success','Comment Send Success!! Thank You For your Comments.');
        return redirect()->back();
       
    }
    
    public function category_blog($slug){
       $category = Catagory::where('type',2)->where('slug',$slug)->first();
       $posts =post_catagory::latest()->where('catagory_id',$category->id)->paginate(10);
        $lposts =Post::latest()->where('type',0)->where('status',true)->limit(10)->get();
        $categories =Catagory::where('type',2)->get();
        return view('welcome.blog.ctg_blog',compact('posts','categories','lposts'));
        
    }
    
    public function customer_opinion(){
        $reviews =Review::latest()->where('type',0)->where('status',true)->where('fetured',false)->paginate(10);
        $freviews =Review::latest()->where('type',0)->where('status',true)->where('fetured',true)->limit(10)->get();
        return view('welcome.review.customer_opinion',compact('reviews','freviews'));
    }
    
    public function customer_opinion_review(Request $r){

        $check = $this->validate($r,[
            'title' => 'required|max:200',
            'star' => 'required|numeric',
            'review' => 'required|max:1000',
            'name' => 'required|max:200',
        ]);
        
        if(!$check){
        Session::flash('error','Input are Not validated');
        return redirect()->back();
       }
       
       $today =Carbon::now();
       
       $m = $today->format('F');
       
       $d =$today->format('d');
       $y =$today->format('Y');
      
       $review =new Review();
       $review->title=$r->title;
       $review->name=$r->name;
       $review->content=$r->review;
       $review->star=$r->star;
       $review->type=0;
       $review->review_date=$m.' '.$d.', '.$y;
       $review->fetured=false;
       $review->status=false;
       $review->author_id=0;
       $review->save();
       Session()->flash('success','Review Send Success!! Thank You For your Review.');
        return redirect()->back();
    }
    
    public function contact_us(){
        return view('welcome.pages.contact_us');
    }
    
    public function coupon(){
        return view('welcome.pages.coupon');
    }
    
    public function payment_method(){
        return view('welcome.pages.payment_method');
    }
    
    public function refund_policy(){
        return view('welcome.pages.refund_policy');
    }
    
    public function terms_service(){
        return view('welcome.pages.terms_service');
    }
    
    public function privacy_policy(){
        return view('welcome.pages.privacy_policy');
    }
    
    public function site_map(){
        return view('welcome.pages.site_map');
    }
    
    
    
    
    
    public function search(Request $r){
        $check = $this->validate($r,[
            's' => 'required|max:191',
        ]);
        
        if(!$check){
        Session::flash('error','Image File Not validated');
        return redirect()->back();
       }

        $posts =Post::where('status',true)->where('name','LIKE','%'.$r->s.'%')->limit(100)->get();
    	return view('welcome.seaechresult',compact('posts'));
    }
    
    public function catagoryview($slug){
    	$ctg =catagory::where('slug',$slug)->first();
    	if(!$ctg){
    		return back();
    	}

    	$products =Service::where('ctg_id',$ctg->id)->latest()->paginate(12);
    	return view('catagory',compact('ctg','products'));
    }

    public function pageview($slug){
        $page =Page::where('slug',$slug)->first();
        if(!$page){
          return back();
        }
        $files =Media::where('page_id',$page->id)->get();
        return view('welcome.pages.pageview',compact('page','files'));
    	
    }

    public function postview($slug){
    	$post =Post::where('slug',$slug)->first();
    	if(!$post){
    		return back();
    	}
        $view ='blog_'.$post->id;
        if(!Session::has($view)){
            $post->increment('view');
            Session::put($view,1);
        }
    	return view('welcome.postview',compact('post'));
    }




    public function  service($slug){
        $service =Service::where('slug',$slug)->first();
        if(!$service){
          return back();
        }
        return view('product',compact('service'));
    }


    public function notifymail(Request $r){
 
        $check = $this->validate($r,[
            'first_name' => 'required|max:191',
            'last_name' => 'required|max:191',
            'address' => 'required|max:191',
            'phone_number' => 'required|max:191',
            'email' => 'required|email|max:191',
            'subject' => 'required|max:191',
            'message' => 'required|max:500',

        ]);

        // the hidden "website" field is a bot trap: people never see it, so if it is filled just pretend it worked
        if (filled($r->input('website'))) {
            Session()->flash('success','Mail Send Success. We are response as soon as possible.');
            return redirect()->to(url()->previous().'#send-message');
        }

        // Recipient and SMTP come from Admin > Mail Setting
        $site = \App\General::site();
        $to = $site ? $site->contactRecipient() : 'info@natoreit.com';
        $from = $site ? $site->applyMailConfig() : [];

        try {
            Mail::to($to)->send(new NotifyMail($r, $from));
        } catch (\Throwable $e) {
            \Log::error('Contact form mail failed: '.$e->getMessage());
            Session()->flash('error','Sorry, your message could not be sent right now. Please call us or try again later.');
            return redirect()->to(url()->previous().'#send-message')->withInput();
        }
        Session()->flash('success','Thank you! Your message has been sent. We will get back to you as soon as possible.');
        // jump back to the form so the message is seen right away
        return redirect()->to(url()->previous().'#send-message');
    }
    
    public function subscribe(Request $r){
        return Response()->json([
            'success' => true,
            'subscribemsg' => 'Subscribe Success. Thank You',

          ]);
    }
    /**
     * Home page software tabs: the visitor leaves a phone number in the popup,
     * it is saved, then they are sent on to that software's details page.
     */
    public function softwareLead(Request $r){
        // accept +8801XXXXXXXXX / 8801XXXXXXXXX too, but always store the 11 digit 01XXXXXXXXX form
        $phone = preg_replace('/\D/', '', (string) $r->input('phone'));
        if (str_starts_with($phone, '880')) {
            $phone = substr($phone, 2);
        }
        $r->merge(['phone' => $phone]);

        $data = $r->validate([
            'software' => 'required|integer',
            'name'     => 'nullable|string|max:100',
            'phone'    => ['required', 'digits:11', 'regex:/^01[3-9][0-9]{8}$/'],
        ], [
            'phone.required' => 'Please enter your phone number.',
            'phone.digits'   => 'Phone number must be exactly 11 digits (e.g. 017XXXXXXXX).',
            'phone.regex'    => 'Please enter a valid Bangladeshi mobile number (013 to 019).',
        ]);

        // only active tabs that have a details link can collect leads; the link comes from the database, never from the request
        $tab = SoftwareTab::where('status', true)->find($data['software']);
        if (!$tab || !$tab->link()) {
            return response()->json(['message' => 'This software is not available right now.', 'errors' => ['software' => ['This software is not available right now.']]], 422);
        }

        $lead = SoftwareLead::create([
            'name'       => $data['name'] ?? null,
            'phone'      => $data['phone'],
            'software'   => Str::limit($tab->title, 100, ''),
            'ip'         => $r->ip(),
            'user_agent' => Str::limit((string) $r->userAgent(), 250, ''),
        ]);

        // notify the admin at the Mail Setting address; sent after the response so the popup stays fast,
        // and a mail failure never stops the visitor from reaching the page
        $link = $tab->link();
        dispatch(function () use ($lead, $link) {
            try {
                $site = \App\General::site();
                $to   = $site ? $site->contactRecipient() : 'info@natoreit.com';
                $from = $site ? $site->applyMailConfig() : [];
                Mail::to($to)->send(new \App\Mail\SoftwareLeadMail($lead, $link, $from));
            } catch (\Throwable $e) {
                \Log::error('Software lead mail failed: '.$e->getMessage());
            }
        })->afterResponse();

        return response()->json([
            'success'  => true,
            'redirect' => $tab->link(),
        ]);
    }
    


}
