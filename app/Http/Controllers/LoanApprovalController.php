<?php

namespace App\Http\Controllers;

use App\Mail\LoanApprovedMail;
use App\Mail\LoanRejectedMail;
use App\Models\LoanApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class LoanApprovalController extends Controller
{
    public function approve(LoanApplication $loan): RedirectResponse
    {
        $this->authorize('approve', $loan);

        $loan->update([
            'status' => 'APPROVED',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        $loan->loadMissing('user');
        if (!empty($loan->user?->email)) {
            Mail::to($loan->user->email)->queue(new LoanApprovedMail($loan));
        }

        return back()->with('success', 'Loan approved');
    }

    public function reject(LoanApplication $loan): RedirectResponse
    {
        $this->authorize('reject', $loan);

        $loan->update([
            'status' => 'REJECTED',
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);

        $loan->loadMissing('user');
        if (!empty($loan->user?->email)) {
            Mail::to($loan->user->email)->queue(new LoanRejectedMail($loan));
        }

        return back()->with('success', 'Loan rejected');
    }

    public function hold(LoanApplication $loan): RedirectResponse
    {
        $this->authorize('hold', $loan);

        $loan->update([
            'status' => 'ON_HOLD',
        ]);

        return back()->with('success', 'Loan placed on hold');
    }
}
