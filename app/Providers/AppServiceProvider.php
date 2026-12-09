<?php

namespace App\Providers;

use App\Support\MediaDimensions;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\NodePackageManager;
use Illuminate\Support\NodePackageManagers\Npm;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // `artisan dev` appelle `yarn dlx`, absent de Yarn 1 : on passe par npx
        $this->app->bind(NodePackageManager::class, fn () => new NodePackageManager(new Npm));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Livewire plafonne à 12 Mo par défaut : on aligne sur le maxSize de ProjectResource
        config(['livewire.temporary_file_upload.rules' => ['required', 'file', 'max:102400']]);

        // Hors du dossier public : n'importe quel visiteur peut envoyer un fichier temporaire
        // (via le formulaire de connexion), qui serait sinon servi, voire exécuté s'il s'agit de PHP
        config(['livewire.temporary_file_upload.disk' => 'local']);

        // Stocke les dimensions des images à l'upload pour réserver l'espace
        // côté front (lazy-load sans casser la mesure du scroll).
        Event::listen(MediaHasBeenAddedEvent::class, function (MediaHasBeenAddedEvent $event): void {
            MediaDimensions::store($event->media);
        });
    }
}
