<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\Category;
use App\Models\Commisioner;
use App\Models\Commisioners;
use App\Models\CompanyProfile;
use App\Models\CompanysDisclosure;
use App\Models\CompanysProspectus;
use App\Models\ContactHead;
use App\Models\ContactImage;
use App\Models\ContactOffice;
use App\Models\Creamer;
use App\Models\CSRInformation;
use App\Models\DescribeCompIndex;
use App\Models\Director;
use App\Models\FAQBobaking;
use App\Models\FAQIpilot;
use App\Models\FAQJTC;
use App\Models\FAQLavazza;
use App\Models\FAQMilklab;
use App\Models\FAQMonin;
use App\Models\FAQSantino;
use App\Models\FAQStrawme;
use App\Models\FinancialReport;
use App\Models\Frappe;
use App\Models\Fruitmix;
use App\Models\GeneralMeeting;
use App\Models\InfoIndex;
use App\Models\InstaFeed;
use App\Models\InstaFeed2;
use App\Models\InstaLayout;
use App\Models\IPilot;
use App\Models\IPilot2;
use App\Models\IPilot3;
use App\Models\IPilot4;
use App\Models\IPilot5;
use App\Models\IPilot6;
use App\Models\IPilot7;
use App\Models\JTCBlender;
use App\Models\JTCBlender2;
use App\Models\JTCBlender3;
use App\Models\Lavazza;
use App\Models\Lavazza2;
use App\Models\Lavazza3;
use App\Models\LinkYT;
use App\Models\LinkYTRecipeIndex;
use App\Models\Milklab;
use App\Models\Monin;
use App\Models\News;
use App\Models\NewsIndex;
use App\Models\Noncreamer;
use App\Models\Office;
use App\Models\PressRelease;
use App\Models\RecipeVideo;
use App\Models\RecipeVideoYT;
use App\Models\RecipeVideoYT02;
use App\Models\Sauce;
use App\Models\SizesNonCreamer;
use App\Models\SliderIndex;
use App\Models\Subdistributors;
use App\Models\SubProduct;
use App\Models\Syrup;
use App\Models\Tips;
use App\Models\TipsInner;
use App\Models\TipsInner2;
use App\Models\TipsInner3;
use App\Models\TipsTitle;
use App\Models\VideoLocalIndex;

class FrontendController extends Controller
{
    public function index()
    {
        $slider_indices = SliderIndex::all();
        $video_local_indices = VideoLocalIndex::all();
        $recipe_videos = RecipeVideo::all();
        $link_y_t_recipe_indices = LinkYTRecipeIndex::all();
        $news_indices = NewsIndex::all();
        $describe_comp_indices = DescribeCompIndex::all();
        $info_indices = InfoIndex::all();
        $insta_layouts = InstaLayout::all();

        return view('frontend.index', compact('slider_indices', 'video_local_indices', 'recipe_videos', 'link_y_t_recipe_indices', 'news_indices', 'describe_comp_indices', 'info_indices', 'insta_layouts'));
    }

    public function sub_product()
    {
        $sub_products = SubProduct::all();

        return view('frontend.sub_product', compact('sub_products'));
    }

    public function monin()
    {
        $monins = Monin::all();

        return view('frontend.monin', compact('monins'));
    }

    public function syrup()
    {
        $categories = Category::all();
        $syrups = Syrup::all();

        return view('frontend.syrup', compact('categories', 'syrups'));
    }

    public function fruitmix()
    {
        $categories = Category::all();
        $fruitmixes = Fruitmix::all();

        return view('frontend.fruitmix', compact('categories', 'fruitmixes'));
    }

    public function sauce()
    {
        $categories = Category::all();
        $sauces = Sauce::all();

        return view('frontend.sauce', compact('categories', 'sauces'));
    }

    public function frappe()
    {
        $categories = Category::all();
        $frappes = Frappe::all();

        return view('frontend.frappe', compact('categories', 'frappes'));
    }

    public function dreamy()
    {
        $creamers = Creamer::all();
        $non_creamers = Noncreamer::all();
        $sizes_non_creamers = SizesNonCreamer::all();
        $link_y_t_s = LinkYT::all();

        return view('frontend.dreamy', compact('non_creamers', 'sizes_non_creamers', 'creamers', 'link_y_t_s'));
    }

    public function lavazza()
    {
        $lavazzas = Lavazza::all();

        return view('frontend.lavazza', compact('lavazzas'));
    }

    public function lavazza2()
    {
        $lavazza2s = Lavazza2::all();

        return view('frontend.lavazza2', compact('lavazza2s'));
    }

    public function lavazza3()
    {
        $lavazza3s = Lavazza3::all();

        return view('frontend.lavazza3', compact('lavazza3s'));
    }

    public function milklab()
    {
        $milklabs = Milklab::all();

        return view('frontend.milklab', compact('milklabs'));
    }

    public function creamer()
    {
        $creamers = Creamer::all();

        return view('frontend.creamer', compact('creamers'));
    }

    public function jtc_blenders()
    {
        $j_t_c_blenders = JTCBlender::all();

        return view('frontend.jtc_blender', compact('j_t_c_blenders'));
    }

    public function jtc_blender2s()
    {
        $j_t_c_blender2s = JTCBlender2::all();

        return view('frontend.jtc_blender2', compact('j_t_c_blender2s'));
    }

    public function jtc_blender3s()
    {
        $j_t_c_blender3s = JTCBlender3::all();

        return view('frontend.jtc_blender3', compact('j_t_c_blender3s'));
    }

    public function i_pilots()
    {
        $i_pilots = IPilot::all();

        return view('frontend.i_pilot', compact('i_pilots'));
    }

    public function i_pilot2s()
    {
        $i_pilot2s = IPilot2::all();

        return view('frontend.i_pilot2', compact('i_pilot2s'));
    }

    public function i_pilot3s()
    {
        $i_pilot3s = IPilot3::all();

        return view('frontend.i_pilot3', compact('i_pilot3s'));
    }

    public function i_pilot4s()
    {
        $i_pilot4s = IPilot4::all();

        return view('frontend.i_pilot4', compact('i_pilot4s'));
    }

    public function i_pilot5s()
    {
        $i_pilot5s = IPilot5::all();

        return view('frontend.i_pilot5', compact('i_pilot5s'));
    }

    public function i_pilot6s()
    {
        $i_pilot6s = IPilot6::all();

        return view('frontend.i_pilot6', compact('i_pilot6s'));
    }

    public function i_pilot7s()
    {
        $i_pilot7s = IPilot7::all();

        return view('frontend.i_pilot7', compact('i_pilot7s'));
    }

    public function recipe_video()
    {
        $recipe_video_y_t_s = RecipeVideoYT::all();

        return view('frontend.recipe_video', compact('recipe_video_y_t_s'));
    }

    public function recipe_video02()
    {
        $recipe_video_y_t02_s = RecipeVideoYT02::all();

        return view('frontend.recipe_video02', compact('recipe_video_y_t02_s'));
    }

    public function tips()
    {
        $tips_titles = TipsTitle::all();
        $tips = Tips::all();

        return view('frontend.tips', compact('tips_titles', 'tips'));
    }

    public function tipsinner()
    {
        $tips_titles = TipsTitle::all();
        $tips_inners = TipsInner::all();

        return view('frontend.tipsinner', compact('tips_titles', 'tips_inners'));
    }

    public function tipsinner_02()
    {
        $tips_titles = TipsTitle::all();
        $tips_inner2s = TipsInner2::all();

        return view('frontend.tipsinner_02', compact('tips_titles', 'tips_inner2s'));
    }

    public function tipsinner_03()
    {
        $tips_titles = TipsTitle::all();
        $tips_inner3s = TipsInner3::all();

        return view('frontend.tipsinner_03', compact('tips_titles', 'tips_inner3s'));
    }

    public function InstaFeed()
    {
        $insta_feeds = InstaFeed::all();

        return view('frontend.InstaFeed', compact('insta_feeds'));
    }

    public function InstaFeed2()
    {
        $insta_feed2s = InstaFeed2::all();

        return view('frontend.InstaFeed2', compact('insta_feed2s'));
    }

    public function annual_report()
    {
        $annual_reports = AnnualReport::all();

        return view('frontend.annual_report', compact('annual_reports'));
    }

    public function companys_prospectus()
    {
        $companys_prospectuses = CompanysProspectus::all();

        return view('frontend.companys_prospectus', compact('companys_prospectuses'));
    }

    public function financial_report()
    {
        $financial_reports = FinancialReport::all();

        return view('frontend.financial_report', compact('financial_reports'));
    }

    public function companys_disclosure()
    {
        $companys_disclosures = CompanysDisclosure::all();

        return view('frontend.companys_disclosure', compact('companys_disclosures'));
    }

    public function press_release()
    {
        $press_releases = PressRelease::all();

        return view('frontend.press_release', compact('press_releases'));
    }

    public function general_meeting()
    {
        $general_meetings = GeneralMeeting::all();

        return view('frontend.general_meeting', compact('general_meetings'));
    }

    public function csr_information()
    {
        $c_s_r_information = CSRInformation::all();

        return view('frontend.csr_information', compact('c_s_r_information'));
    }

    public function profile()
    {
        $commisioners = Commisioner::all();
        $directors = Director::all();

        return view('frontend.profile', compact('commisioners', 'directors'));
    }

    public function news()
    {
        $news = News::all();

        return view('frontend.news', compact('news'));
    }

    public function about()
    {
        $company_profiles = CompanyProfile::all();
        $offices = Office::all();

        return view('frontend.about', compact('company_profiles', 'offices'));
    }

    public function contact()
    {
        $contact_heads = ContactHead::all();
        $contact_offices = ContactOffice::all();
        $contact_images = ContactImage::all();
        $subdistributors = Subdistributors::all();

        return view('frontend.contact', compact('contact_heads', 'contact_offices', 'contact_images', 'subdistributors'));
    }

    public function faq_monin()
    {
        $f_a_q_monins = FAQMonin::all();

        return view('frontend.faq_monin', compact('f_a_q_monins'));
    }

    public function faq_lavazza()
    {
        $f_a_q_lavazzas = FAQLavazza::all();

        return view('frontend.faq_lavazza', compact('f_a_q_lavazzas'));
    }

    public function faq_milklab()
    {
        $f_a_q_milklabs = FAQMilklab::all();

        return view('frontend.faq_milklab', compact('f_a_q_milklabs'));
    }

    public function faq_bobaking()
    {
        $f_a_q_bobakings = FAQBobaking::all();

        return view('frontend.faq_bobaking', compact('f_a_q_bobakings'));
    }

    public function faq_santino()
    {
        $f_a_q_santinos = FAQSantino::all();

        return view('frontend.faq_santino', compact('f_a_q_santinos'));
    }

    public function faq_jtc()
    {
        $f_a_q_j_t_c_s = FAQJTC::all();

        return view('frontend.faq_jtc', compact('f_a_q_j_t_c_s'));
    }

    public function faq_strawme()
    {
        $f_a_q_strawmes = FAQStrawme::all();

        return view('frontend.faq_strawme', compact('f_a_q_strawmes'));
    }

    public function faq_ipilot()
    {
        $f_a_q_ipilots = FAQIpilot::all();

        return view('frontend.faq_ipilot', compact('f_a_q_ipilots'));
    }
}
