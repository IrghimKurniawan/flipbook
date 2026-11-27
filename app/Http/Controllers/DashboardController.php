<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalBooks = 0;
        $totalViews = 0;
        $sharedBooks = 0;
        $storageUsed = 0;
        $recentBooks = collect();

        // Total buku milik user
        if (
            Schema::hasTable('books') &&
            Schema::hasColumn('books', 'user_id')
        ) {
            $books = DB::table('books')
                ->where('user_id', $userId);

            $totalBooks = (clone $books)->count();

            // Total ukuran file PDF
            if (Schema::hasColumn('books', 'file_size')) {
                $storageUsed = (clone $books)->sum('file_size');
            }

            // Buku terbaru
            if (Schema::hasColumn('books', 'title')) {
                $recentBooks = (clone $books)
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();
            }

            // Total views
            if (
                Schema::hasTable('reading_analytics') &&
                Schema::hasColumn('reading_analytics', 'book_id')
            ) {
                $totalViews = DB::table('reading_analytics')
                    ->join(
                        'books',
                        'reading_analytics.book_id',
                        '=',
                        'books.id'
                    )
                    ->where('books.user_id', $userId)
                    ->count();
            }

            // Total shared books
            if (
                Schema::hasTable('book_shares') &&
                Schema::hasColumn('book_shares', 'book_id')
            ) {
                $sharedBooks = DB::table('book_shares')
                    ->join(
                        'books',
                        'book_shares.book_id',
                        '=',
                        'books.id'
                    )
                    ->where('books.user_id', $userId)
                    ->distinct()
                    ->count('book_shares.book_id');
            }
        }

        return view('dashboard.index', compact(
            'totalBooks',
            'totalViews',
            'sharedBooks',
            'storageUsed',
            'recentBooks'
        ));
    }
}
