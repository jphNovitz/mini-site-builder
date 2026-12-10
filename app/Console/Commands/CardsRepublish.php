<?php

namespace App\Console\Commands;

use App\Contracts\PublishSiteContract;
use App\Enums\CardStatus;
use App\Models\BusinessCard;
use Illuminate\Console\Command;

class CardsRepublish extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cards:republish';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate the static files of every published card';

    /**
     * Execute the console command.
     */
    public function handle(PublishSiteContract $publishSite): int
    {
        $published = 0;
        $failures = 0;

        $businessCards = BusinessCard::where('status', CardStatus::Published)->get();
        foreach ($businessCards as $businessCard) {
            try {
                $publishSite->create($businessCard);
                $published++;
                $this->info('Republished: '.$businessCard->slug);
            } catch (\Throwable $e) {
                $failures++;
                $this->error('Error republishing business card: '.$businessCard->slug.'. Error: '.$e->getMessage());
            }
        }

        if ($failures) {
            $this->error("{$published} card(s) republished, {$failures} failed.");

            return self::FAILURE;
        }

        $this->info("{$published} card(s) republished.");

        return self::SUCCESS;
    }
}
