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

        return back()->with('success', 'Thanks! Ironstride will follow up within one business day — sooner for lost-shoe emergencies when the route allows.');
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
            'hoof-trim' => [
                'title' => 'Hoof Trim',
                'summary' => 'Balanced trim with cycle notes for barefoot or between shoeings.',
                'body' => 'Ironstride logs intervals so the next trim is scheduled before the hoof overgrows into cracks.',
                'image' => 'https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80',
            ],
            'performance-shoe' => [
                'title' => 'Performance Shoeing',
                'summary' => 'Sport shoeing with package notes for hunters, jumpers, and pleasure horses.',
                'body' => 'Shoeing jobs store shoe size, nail preference, and pad use so the truck arrives prepared.',
                'image' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80',
            ],
            'therapeutic-reset' => [
                'title' => 'Therapeutic Reset',
                'summary' => 'Vet-collaborative resets with documented angles and follow-up windows.',
                'body' => 'Therapeutic work includes photo notes and next-check dates on the horse record.',
                'image' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80',
            ],
            'glue-on-package' => [
                'title' => 'Glue-On Package',
                'summary' => 'Glue-on shoe options when nailing is not appropriate.',
                'body' => 'Glue-ons are inventoried as kits so barns are not surprised mid-visit.',
                'image' => 'https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80',
            ],
            'barn-day-package' => [
                'title' => 'Barn-Day Package',
                'summary' => 'Multi-horse barn days with sequenced stalls and shared travel fee.',
                'body' => 'Barn days cluster horses by stall order so farriers waste less time moving equipment.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'emergency-reset' => [
                'title' => 'Emergency Reset',
                'summary' => 'Lost-shoe or acute reset callouts when schedule allows.',
                'body' => 'Emergency resets are slotted around routes — we confirm ETA honestly rather than overpromising.',
                'image' => 'https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
