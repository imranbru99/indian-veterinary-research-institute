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

        return back()->with('success', 'Thanks! Ivriwell will follow up within one business day.');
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
            'veterinary-skills-diagnostic' => [
                'title' => 'Veterinary Skills Diagnostic',
                'summary' => 'Baseline skills map before the first tutoring pack.',
                'body' => 'Ivriwell starts with a skills map so mentor hours hit gaps that defendable milestones need.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'clinical-methods-coaching' => [
                'title' => 'Clinical Methods Coaching',
                'summary' => 'Concept rebuilds and practice sets by grade band.',
                'body' => 'STEM jobs store topic notes so the next mentor session builds on the last — not a cold restart.',
                'image' => 'https://images.unsplash.com/photo-1552733407-5709f256b660?auto=format&fit=crop&w=1600&q=80',
            ],
            'journal-evidence-review-block' => [
                'title' => 'Journal Evidence Review Block',
                'summary' => 'Decoding, fluency, and comprehension coaching.',
                'body' => 'Literature blocks pace survey synthesis without drowning the cohort timeline.',
                'image' => 'https://images.unsplash.com/photo-1507149837830-9e24840e49a0?auto=format&fit=crop&w=1600&q=80',
            ],
            'izatnagar-lab-studio' => [
                'title' => 'Izatnagar Lab Studio',
                'summary' => 'Supervised after-school work with start rituals.',
                'body' => 'Labs capture attendance and subject focus so parents see what got finished.',
                'image' => 'https://images.unsplash.com/photo-1444212477525-4b20b68347b1?auto=format&fit=crop&w=1600&q=80',
            ],
            'graduate-veterinary-cohort' => [
                'title' => 'Graduate Veterinary Cohort',
                'summary' => 'Peer cohorts with shared goals and check-ins.',
                'body' => 'Cohorts keep attendance and homework checkpoints on the ERP enrollment record.',
                'image' => 'https://images.unsplash.com/photo-1516734219346-0b56ec7e0c9c?auto=format&fit=crop&w=1600&q=80',
            ],
            'dean-progress-review' => [
                'title' => 'Dean Progress Review',
                'summary' => 'Monthly reviews with next-step goals.',
                'body' => 'Reviews attach score trends and classroom notes families can share with teachers.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
