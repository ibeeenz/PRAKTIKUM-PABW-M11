<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // GET /api/loans
    public function index(): JsonResponse
    {
        return response()->json(Loan::with('book')->latest()->get());
    }

    // GET /api/loans/{id}
    public function show($id): JsonResponse
    {
        return response()->json($this->findLoan($id)->load('book'));
    }

    // POST /api/loans - user_id otomatis dari pengguna yang login
    public function store(StoreLoanRequest $request): JsonResponse
    {
        $loan = $request->user()->loans()->create($request->validated());

        return response()->json($loan->load('book'), 201);
    }

    // PATCH /api/loans/{id} - hanya pemilik
    public function update(UpdateLoanRequest $request, $id): JsonResponse
    {
        $loan = $this->findOwnedLoan($request, $id);
        $loan->update($request->validated());

        return response()->json($loan->load('book'));
    }

    // DELETE /api/loans/{id} - hanya pemilik
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->findOwnedLoan($request, $id)->delete();

        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }

    private function findLoan($id): Loan
    {
        $loan = Loan::find($id);

        if (! $loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        return $loan;
    }

    // Hanya pemilik peminjaman yang boleh lanjut
    private function findOwnedLoan(Request $request, $id): Loan
    {
        $loan = $this->findLoan($id);

        if ($loan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah peminjaman ini');
        }

        return $loan;
    }
}