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

        return back()->with('success', 'Thanks! Kinstead will follow up within one business day.');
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
            'accessibility-planning' => [
                'title' => 'Accessibility Planning',
                'summary' => 'Entries, baths, and circulation sized for walkers and caregivers.',
                'body' => 'Kinstead maps grades, door widths, and wet-room options so the flat works on day one — not after an expensive remodel.',
                'image' => 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-adu-permit' => [
                'title' => 'Family ADU Permit Support',
                'summary' => 'Plan sets tuned for Portland multigenerational use.',
                'body' => 'We prepare drawings and notes that match local accessory dwelling rules, then manage comment cycles until permits release.',
                'image' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498b?auto=format&fit=crop&w=1600&q=80',
            ],
            'granny-flat-build' => [
                'title' => 'Granny Flat Build',
                'summary' => 'Weather-ready shells and finishes for PNW rain.',
                'body' => 'From foundation through weather barrier, we build flats that stay dry and quiet next to the main house.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'accessible-bath' => [
                'title' => 'Accessible Bath Package',
                'summary' => 'Curbless showers, grab-ready blocking, and comfort-height fixtures.',
                'body' => 'Bathrooms make or break aging-in-place. We rough blocking and choose fixtures families can use safely for years.',
                'image' => 'https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=1600&q=80',
            ],
            'quiet-hvac' => [
                'title' => 'Quiet HVAC & Sound',
                'summary' => 'Mini-splits and insulation strategies that respect both homes.',
                'body' => 'Two households need thermal comfort without noisy crossover. Kinstead specs systems and assemblies for privacy.',
                'image' => 'https://images.unsplash.com/photo-1600566752229-450f59d4c2b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-handoff' => [
                'title' => 'Caregiver Handoff Packet',
                'summary' => 'Keys, systems, and maintenance notes for family caregivers.',
                'body' => 'We document thermostats, shutoffs, and warranty contacts so the next person helping Mom or Dad is not guessing.',
                'image' => 'https://images.unsplash.com/photo-1600210491892-03d54c0aaf43?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
