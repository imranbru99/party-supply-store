<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Festoon Lane will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'balloon-styling' => [
                'title' => 'Balloon Styling',
                'summary' => 'Garlands, arches, and centerpiece clusters by color board.',
                'body' => 'Festoon balloon jobs include helium estimates and install windows on the order.',
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tableware-package' => [
                'title' => 'Tableware Package',
                'summary' => 'Plates, cups, napkins, and flatware matched to theme.',
                'body' => 'Packages count place settings so guest counts stay honest.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
            'decor-rental' => [
                'title' => 'Décor Rental',
                'summary' => 'Stands, backdrops, chargers, and linen sets with return dates.',
                'body' => 'Rentals leave with photo checklists and damage deposits.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
            'helium-fill-service' => [
                'title' => 'Helium Fill Service',
                'summary' => 'In-store fills and tank loans for DIY balloon runs.',
                'body' => 'Fill tickets log tank levels before Saturday peaks.',
                'image' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-pull-list' => [
                'title' => 'Custom Pull List',
                'summary' => 'SKU-by-SKU carts built from your color and quantity sheet.',
                'body' => 'Pull lists stage shelves the day before pickup so you are not waiting.',
                'image' => 'https://images.unsplash.com/photo-1527529480382-f95c4cd3c3d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-pickup-window' => [
                'title' => 'Event Pickup Window',
                'summary' => 'Timed counter slots for large orders and rental returns.',
                'body' => 'Pickup windows reserve carts and staff so event morning stays calm.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
