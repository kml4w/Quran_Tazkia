<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Tracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggleBookmark(Request $request)
    {
        $request->validate([
            'surah_id' => 'required|integer',
            'verse_number' => 'required|integer',
        ]);

        $user = Auth::user();

        $bookmark = Bookmark::where('user_id', $user->id)
            ->where('surah_id', $request->surah_id)
            ->where('verse_number', $request->verse_number)
            ->first();

        if ($bookmark) {
            $bookmark->delete();

            return response()->json(['status' => 'removed']);
        } else {
            Bookmark::create([
                'user_id' => $user->id,
                'surah_id' => $request->surah_id,
                'verse_number' => $request->verse_number,
            ]);

            return response()->json(['status' => 'added']);
        }
    }

    public function updateTracker(Request $request)
    {
        $request->validate([
            'surah_id' => 'required|integer',
            'verse_number' => 'required|integer',
        ]);

        $user = Auth::user();

        $tracker = Tracker::firstOrNew(['user_id' => $user->id]);
        $tracker->surah_id = $request->surah_id;
        $tracker->verse_number = $request->verse_number;
        $tracker->save();

        return response()->json(['status' => 'updated']);
    }
}
