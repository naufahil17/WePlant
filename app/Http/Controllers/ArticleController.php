<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        // If user is authenticated (except admin), redirect to their dashboard
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin can access articles
            if ($user->role === 'admin') {
                $articles = Article::where('status', 'published')
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
                
                return view('pages.articles', compact('articles'));
            }
            
            // Other roles redirect to dashboard
            switch ($user->role) {
                case 'farmer':
                    return redirect()->route('farmer.dashboard');
                case 'partner':
                    return redirect()->route('partner.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('home');
            }
        }
        
        // Guest users can access articles
        $articles = Article::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->paginate(9);
        
        return view('pages.articles', compact('articles'));
    }
    
    public function show($id)
    {
        // If user is authenticated (except admin), redirect to their dashboard
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin can access articles
            if ($user->role === 'admin') {
                $article = Article::where('status', 'published')->findOrFail($id);
                
                // Increment views
                $article->increment('views');
                
                return view('pages.article-detail', compact('article'));
            }
            
            // Other roles redirect to dashboard
            switch ($user->role) {
                case 'farmer':
                    return redirect()->route('farmer.dashboard');
                case 'partner':
                    return redirect()->route('partner.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('home');
            }
        }
        
        // Guest users can access articles
        $article = Article::where('status', 'published')->findOrFail($id);
        
        // Increment views
        $article->increment('views');
        
        return view('pages.article-detail', compact('article'));
    }
}
