<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('urutan', 'asc')->get();

        return view(
            'admin.bannerAdmin',
            compact('banners')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'judul' => 'required|max:100',

            'quote' => 'nullable|max:200',

            'background_banner' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'cover_buku' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'urutan' => 'required|integer',

            'status_banner' =>
                'required|in:aktif,nonaktif',

        ]);

        $background = $request->file('background_banner')
            ->store('banner_background', 'public');

        $cover = $request->file('cover_buku')
            ->store('banner_cover', 'public');

        Banner::create([

            'judul' => $request->judul,

            'quote' => $request->quote,

            'background_banner' => $background,

            'cover_buku' => $cover,

            'urutan' => $request->urutan,

            'status' => $request->status_banner

        ]);

        return redirect()
            ->route('bannerAdmin')
            ->with(
                'success',
                'Banner berhasil ditambahkan'
            );
    }

        public function edit($id)
    {
        $banners = Banner::latest()->get();

        $editBanner = Banner::findOrFail($id);

        return view(
            'admin.bannerAdmin',
            compact(
                'banners',
                'editBanner'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $banner->judul = $request->judul;
        $banner->quote = $request->quote;
        $banner->urutan = $request->urutan;
        $banner->status = $request->status_banner;

        if ($request->hasFile('background_banner')) {

            $path = $request
                ->file('background_banner')
                ->store('banner', 'public');

            $banner->background_banner = $path;
        }

        if ($request->hasFile('cover_buku')) {

            $path = $request
                ->file('cover_buku')
                ->store('banner', 'public');

            $banner->cover_buku = $path;
        }

        $banner->save();

        return redirect()
            ->route('banner.index');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        $banner->delete();

        return redirect()
            ->route('banner.index');
    }
}
