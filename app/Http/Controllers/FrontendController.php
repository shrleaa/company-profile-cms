<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\ContactMessage;
use App\Models\PageSeo;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Team;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    private function getSettings()
    {
        return Cache::remember('company_settings', 3600, fn() => CompanySetting::first());
    }

    private function getSeo(string $key)
    {
        return Cache::remember("page_seo_{$key}", 3600, fn() => PageSeo::where('page_key', $key)->first());
    }

    public function home()
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('home');
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $portfolios = Portfolio::with('category')->where('is_active', true)->where('is_featured', true)->latest()->take(6)->get();
        $clients = Client::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->latest()->get();
        $posts = Post::with(['category', 'author'])->where('status', 'published')->latest('published_at')->take(3)->get();

        return view('frontend.home', compact('setting', 'seo', 'sliders', 'services', 'portfolios', 'clients', 'testimonials', 'posts'));
    }

    public function about()
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('about');
        $teams = Team::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.about', compact('setting', 'seo', 'teams'));
    }

    public function services()
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('services');
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.services.index', compact('setting', 'seo', 'services'));
    }

    public function serviceDetail(string $slug)
    {
        $setting = $this->getSettings();
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $otherServices = Service::where('is_active', true)->where('id', '!=', $service->id)->orderBy('sort_order')->take(4)->get();

        return view('frontend.services.show', compact('setting', 'service', 'otherServices'));
    }

    public function portfolios(Request $request)
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('portfolios');
        $categories = PortfolioCategory::orderBy('name')->get();

        $portfolios = Portfolio::with('category')
            ->where('is_active', true)
            ->when($request->kategori, function ($q, $slug) {
                $q->whereHas('category', fn($cat) => $cat->where('slug', $slug));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.portfolios.index', compact('setting', 'seo', 'categories', 'portfolios'));
    }

    public function portfolioDetail(string $slug)
    {
        $setting = $this->getSettings();
        $portfolio = Portfolio::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('frontend.portfolios.show', compact('setting', 'portfolio'));
    }

    public function posts(Request $request)
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('posts');
        $categories = PostCategory::withCount(['posts' => fn($q) => $q->where('status', 'published')])->get();

        $posts = Post::with(['category', 'author'])
            ->where('status', 'published')
            ->when($request->q, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($request->kategori, fn($q, $slug) => $q->whereHas('category', fn($cat) => $cat->where('slug', $slug)))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('frontend.posts.index', compact('setting', 'seo', 'categories', 'posts'));
    }

    public function postDetail(string $slug)
    {
        $setting = $this->getSettings();
        $post = Post::with(['category', 'author'])->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $relatedPosts = Post::with('category')
            ->where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.posts.show', compact('setting', 'post', 'relatedPosts'));
    }

    public function contact()
    {
        $setting = $this->getSettings();
        $seo = $this->getSeo('contact');

        return view('frontend.contact', compact('setting', 'seo'));
    }

    public function sendContact(Request $request)
    {
        // Honeypot Trap Anti-Spam (PRD 6.1)
        if ($request->filled('website_hp')) {
            return back()->with('success', 'Pesan Anda telah terkirim.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:3000',
        ]);

        $msg = ContactMessage::create($validated);

        // Kirim notifikasi email ke perusahaan jika email dikonfigurasi
        $setting = $this->getSettings();
        if ($setting && $setting->email) {
            try {
                Mail::raw("Pesan baru dari {$msg->name} ({$msg->email} / {$msg->phone}):\n\n{$msg->message}", function ($mail) use ($setting, $msg) {
                    $mail->to($setting->email)->subject('Pesan Website Baru: ' . ($msg->subject ?? 'Tanpa Subjek'));
                });
            } catch (\Throwable $e) {
                // Tetap lanjutkan jika SMTP lokal belum dikonfigurasi
            }
        }

        return back()->with('success', 'Terima kasih! Pesan Anda berhasil dikirim dan akan segera kami tindak lanjuti.');
    }

    public function sitemap()
    {
        $services = Service::where('is_active', true)->get();
        $portfolios = Portfolio::where('is_active', true)->get();
        $posts = Post::where('status', 'published')->get();

        return response()
            ->view('frontend.sitemap', compact('services', 'portfolios', 'posts'))
            ->header('Content-Type', 'text/xml');
    }
}