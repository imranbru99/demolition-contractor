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

        return back()->with('success', 'Thanks! Breakline will follow up within one business day.');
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
            'interior-strip-out' => [
                'title' => 'Interior Strip-Out',
                'summary' => 'Selective soft demo for TI and remodel handoffs with salvage pulls.',
                'body' => 'Breakline removes finishes, fixtures, and non-structural elements while protecting adjacent spaces with documented containment.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'structural-demolition' => [
                'title' => 'Structural Demolition',
                'summary' => 'Building and addition teardown with engineered sequence plans.',
                'body' => 'Structural scopes include disconnect coordination, fall zones, and staged load-out windows.',
                'image' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80',
            ],
            'concrete-breaking' => [
                'title' => 'Concrete Breaking',
                'summary' => 'Slab, footing, and pad removal with rebar separation notes.',
                'body' => 'Concrete break jobs log equipment days, haul tickets, and recycle destinations.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'debris-haul-off' => [
                'title' => 'Debris Haul-Off',
                'summary' => 'Roll-off staging and load tickets tied to the demo job record.',
                'body' => 'Haul packages cover dumpster rotations and tip fees tracked against the quote.',
                'image' => 'https://images.unsplash.com/photo-1589939705384-b54122f87436?auto=format&fit=crop&w=1600&q=80',
            ],
            'site-clearing' => [
                'title' => 'Site Clearing',
                'summary' => 'Lot clearing and remnant removal ahead of new foundations.',
                'body' => 'Clearing crews photograph before/after and flag utilities before dig.',
                'image' => 'https://images.unsplash.com/photo-1590642916589-592b180ae252?auto=format&fit=crop&w=1600&q=80',
            ],
            'salvage-coordination' => [
                'title' => 'Salvage Coordination',
                'summary' => 'Fixture and material salvage pulls for reuse or donation.',
                'body' => 'Salvage lists are inventoried before hard demo so owners keep recoverable value.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
