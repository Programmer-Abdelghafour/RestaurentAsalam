<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\SubscribeNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(SubscribeNewsletterRequest $request): RedirectResponse
    {
        NewsletterSubscriber::create($request->validated());

        return redirect()->to(url()->previous().'#newsletter')
            ->with('newsletter_success', 'Bienvenue dans le cercle Royal ! Vous recevrez nos prochaines actualités.');
    }
}
