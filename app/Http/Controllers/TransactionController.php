<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    /**
     * Display a listing of all transactions.
     * Eager loads user and buku relationships to avoid N+1 queries.
     *
     * GET /api/transactions
     */
    public function index(): JsonResponse
    {
        $transactions = Transaction::with(['user', 'buku'])->latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Transactions retrieved successfully',
            'data'    => $transactions,
        ], 200);
    }

    /**
     * Store a newly created transaction in storage.
     *
     * POST /api/transactions
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id'              => 'required|integer|exists:users,id',
            'buku_id'              => 'required|integer|exists:books,id',
            'tanggal_pinjam'       => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_pinjam',
            'status'               => 'sometimes|in:pinjam,terlambat,selesai',
            'denda'                => 'required|integer|min:0',
        ]);

        $transaction = Transaction::create($validated);

        // Reload with relationships for the response
        $transaction->load(['user', 'buku']);

        return response()->json([
            'status'  => true,
            'message' => 'Transaction created successfully',
            'data'    => $transaction,
        ], 201);
    }

    /**
     * Display the specified transaction.
     * Eager loads user and buku relationships.
     *
     * GET /api/transactions/{id}
     */
    public function show(string $id): JsonResponse
    {
        $transaction = Transaction::with(['user', 'buku'])->find($id);

        if (! $transaction) {
            return response()->json([
                'status'  => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Transaction retrieved successfully',
            'data'    => $transaction,
        ], 200);
    }

    /**
     * Update the specified transaction in storage.
     *
     * PUT /api/transactions/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $transaction = Transaction::find($id);

        if (! $transaction) {
            return response()->json([
                'status'  => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        $validated = $request->validate([
            'user_id'              => 'sometimes|integer|exists:users,id',
            'buku_id'              => 'sometimes|integer|exists:books,id',
            'tanggal_pinjam'       => 'sometimes|date',
            'tanggal_pengembalian' => 'sometimes|date|after_or_equal:tanggal_pinjam',
            'status'               => 'sometimes|in:pinjam,terlambat,selesai',
            'denda'                => 'sometimes|integer|min:0',
        ]);

        $transaction->update($validated);

        // Reload with relationships for the response
        $transaction->load(['user', 'buku']);

        return response()->json([
            'status'  => true,
            'message' => 'Transaction updated successfully',
            'data'    => $transaction,
        ], 200);
    }

    /**
     * Remove the specified transaction from storage.
     *
     * DELETE /api/transactions/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $transaction = Transaction::find($id);

        if (! $transaction) {
            return response()->json([
                'status'  => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Transaction deleted successfully',
        ], 200);
    }
}
