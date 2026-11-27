<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HadistController extends Controller
{
    public function index()
    {
        $books = DB::connection('hadist')
            ->table('book_hadits')
            ->select('id', 'name', 'name_arabic')
            ->orderBy('id')
            ->get()
            ->map(function ($book) {
                $book->total_hadits = DB::connection('hadist')
                    ->table('haditses')
                    ->where('id_book', $book->id)
                    ->count();

                return $book;
            });

        $tema = DB::connection('hadist')
            ->table('theme_hadits')
            ->select('id', 'name')
            ->orderBy('id')
            ->get();

        $kedudukan = DB::connection('hadist')
            ->table('kedudukan_hadits')
            ->select('id', 'name')
            ->orderBy('id')
            ->get();

        return view('hadist.index', compact('books', 'tema', 'kedudukan'));
    }

    public function showBook(int $bookId)
    {
        $book = DB::connection('hadist')
            ->table('book_hadits')
            ->where('id', $bookId)
            ->first();

        if (! $book) {
            abort(404);
        }

        $kitabList = DB::connection('hadist')
            ->table('kitab_hadits')
            ->where('id_book', $bookId)
            ->orderByRaw("CAST(SUBSTRING_INDEX(id, ':', -1) AS UNSIGNED)")
            ->get()
            ->map(function ($kitab) {
                // Encode colon to hyphen for URL safety: "1:10" -> "1-10"
                $kitab->url_id = str_replace(':', '-', $kitab->id);

                return $kitab;
            });

        $totalHadits = DB::connection('hadist')
            ->table('haditses')
            ->where('id_book', $bookId)
            ->count();

        return view('hadist.book', compact('book', 'kitabList', 'totalHadits'));
    }

    public function showKitab(int $bookId, string $kitabId)
    {
        // Decode URL-safe kitabId: "1-10" -> "1:10"
        $kitabIdDecoded = str_replace('-', ':', $kitabId);

        $book = DB::connection('hadist')
            ->table('book_hadits')
            ->where('id', $bookId)
            ->first();

        $kitab = DB::connection('hadist')
            ->table('kitab_hadits')
            ->where('id', $kitabIdDecoded)
            ->where('id_book', $bookId)
            ->first();

        if (! $book || ! $kitab) {
            abort(404);
        }

        $babList = DB::connection('hadist')
            ->table('bab_hadits')
            ->where('id_kitab', $kitabIdDecoded)
            ->orderByRaw("CAST(SUBSTRING_INDEX(id, ':', -1) AS UNSIGNED)")
            ->get();

        $hadits = DB::connection('hadist')
            ->table('haditses')
            ->where('id_kitab', $kitabIdDecoded)
            ->orderBy('number_hadits')
            ->paginate(30);

        return view('hadist.kitab', compact('book', 'kitab', 'babList', 'hadits'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $results = collect();

        if (strlen($query) >= 3) {
            $results = DB::connection('hadist')
                ->table('haditses')
                ->join('book_hadits', 'haditses.id_book', '=', 'book_hadits.id')
                ->where(function ($q) use ($query) {
                    $q->where('haditses.arabic', 'like', "%{$query}%")
                        ->orWhere('haditses.indonesia', 'like', "%{$query}%");
                })
                ->select('haditses.id', 'haditses.id_book', 'haditses.id_kitab', 'haditses.number_hadits', 'haditses.arabic', 'haditses.indonesia', 'haditses.albani', 'book_hadits.name as book_name')
                ->limit(30)
                ->get();
        }

        if ($request->wantsJson()) {
            return response()->json(['results' => $results, 'query' => $query]);
        }

        return view('hadist.search', compact('results', 'query'));
    }
}
