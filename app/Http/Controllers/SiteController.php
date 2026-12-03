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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Professional Control Panel',
                'category' => 'Professional services',
                'blurb' => 'Matter, Opened, Hours, Fee, Reference, Balance',
                'body' => 'Driftgate records Professional Control Panel for Professional Control Panel in Accra.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Professional Control Panel',
                'category' => 'Professional services',
                'blurb' => 'Account, Contact, Reference, Quantity, Window end, Source',
                'body' => 'Driftgate records Accounts · Professional Control Panel for Professional Control Panel in Accra.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Driftgate',
                'category' => 'Professional services',
                'blurb' => 'Money record, Money state, Reference, Chase on, Receipt sent, Currency',
                'body' => 'Driftgate records Money · Driftgate for Professional Control Panel in Accra.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Accra',
                'category' => 'Professional services',
                'blurb' => 'Role title, Shift, Hourly rate, Hired, Station, Badge',
                'body' => 'Driftgate records Crew · Accra for Professional Control Panel in Accra.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Professional Control Panel',
                'category' => 'Professional services',
                'blurb' => 'Item, Supplier SKU, Pack quantity, Contract until, Ships from, Currency',
                'body' => 'Driftgate records Suppliers · Professional Control Panel for Professional Control Panel in Accra.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Driftgate',
                'category' => 'Professional services',
                'blurb' => 'Location, Severity, File reference, Visible to the team, Happened, Time',
                'body' => 'Driftgate records Diary · Driftgate for Professional Control Panel in Accra.',
                'image' => '',
            ],
        ];
    }
}
