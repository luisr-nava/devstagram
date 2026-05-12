<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    use AuthorizesRequests;

    //
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }
    public function index(User $user)
    {
        // dd(auth()->user());

        // dd(Auth::user());

        $post = Post::where('user_id', $user->id)->latest()->paginate(20);
        // dd($post);
        return view('dashboard', [
            'user' => $user,
            'posts' => $post
        ]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {

        $request->validate([
                    'titulo' => 'required|max:255',
                    'descripcion' => 'required',
                    'imagen' => 'required'
                ]);

        // Post::create([
        //     'title' => $request->titulo,
        //     'content' => $request->descripcion,
        //     'imagen' => $request->imagen,
        //     'user_id' => Auth::user()->id
        // ]);

        // $post = new Post;
        // $post->title = $request->titulo;
        // $post->content = $request->descripcion;
        // $post->imagen = $request->imagen;
        // $post->user_id = Auth::user()->id;
        // $post->save();

        $request->user()->posts()->create([
            'title' => $request->titulo,
            'content' => $request->descripcion,
            'imagen' => $request->imagen,
            'user_id' => Auth::user()->id
        ]);

        return redirect()->route('posts.index', Auth::user()->username);
    }

    public function show(User $user, Post $post)
    {
        return view('posts.show', [
            'post' => $post,
            'user' => $user
        ]);
    }

    public function destroy(Post $post)
    {

        $this->authorize('delete', $post);
        $post->delete();

        // eliminar una imagen
        $imagen_path = public_path('uploads/'. $post->imagen);
        if(File::exists($imagen_path)){
            unlink($imagen_path);
            // File::delete();
        }
        return redirect()->route('posts.index', Auth::user()->username);
    }
}
// ea9839c3-5eb5-40df-9b20-1956fe686369.jpg
