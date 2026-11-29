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

        return back()->with('success', 'Thanks! Courtspan will follow up within one business day.');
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
            'intake-brief' => [
                'title' => 'Intake Brief',
                'summary' => 'Palaces, courts, and wing band.',
                'body' => 'Courtspan stores court windows and the first wing hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1600&q=80',
            ],
            'court-match-desk' => [
                'title' => 'Court Match Desk',
                'summary' => 'Courts sequenced for the stay.',
                'body' => 'Match jobs publish consult times and court notes.',
                'image' => 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1600&q=80',
            ],
            'palace-itinerary' => [
                'title' => 'Palace Itinerary',
                'summary' => 'Days sequenced by court pace.',
                'body' => 'Palace jobs store salon notes and schedule backups.',
                'image' => 'https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'wing-lodging' => [
                'title' => 'Wing Lodging',
                'summary' => 'Suite and wing windows.',
                'body' => 'Lodging jobs attach maps and ocean-wing holds.',
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'butler-packet' => [
                'title' => 'Butler Packet',
                'summary' => 'Docs, kits, and handoffs.',
                'body' => 'Butler jobs publish delivery windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1600&q=80',
            ],
            'stay-week-support' => [
                'title' => 'Stay-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next specialist callback.',
                'image' => 'https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
