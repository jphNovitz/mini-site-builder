<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\PublishSiteContract;
use App\Contracts\SendApprovalNotificationEmailContract;
use App\Enums\CardStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessCardStoreRequest;
use App\Models\BusinessCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BusinessCardController extends Controller
{
    public function index(Request $request)
    {
        $businessCards = BusinessCard::when(
            $request->query('status'),
            fn ($query, $status) => $query->where('status', $status)
        )->get();

        return view('admin.business-card.index', compact('businessCards'));

    }

    public function show(BusinessCard $businessCard)
    {
        return view('admin.business-card.show', compact('businessCard'));
    }

    public function edit(BusinessCard $businessCard)
    {
        return view('admin.business-card.edit', [
            'businessCard' => $businessCard,
        ]);
    }

    public function update(BusinessCard $businessCard, PublishSiteContract $publishSite, BusinessCardStoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')
                ->store('logos', 'public');
        }

        $oldSlug = $businessCard->slug;

        $businessCard->update($data);

        if ($businessCard->slug !== $oldSlug) {
            File::deleteDirectory(public_path('c/'.$oldSlug));
        }

        if ($businessCard->status === CardStatus::Published) {
            $publishSite->create($businessCard);
        }

        return redirect()->route('admin.cards.show', $businessCard)->with('success', 'Carte mise à jour avec succès.');

    }

    public function approve(BusinessCard $businessCard, PublishSiteContract $publishSite, SendApprovalNotificationEmailContract $sendApprovalNotificationEmail, Request $request)
    {
        $publishSite->create($businessCard);
        $businessCard->status = 'published';
        $businessCard->save();

        $sendApprovalNotificationEmail->send($businessCard);

        return redirect()->route('admin.cards.index')->with('success', 'Carte approuvée avec succès.');
    }
}
