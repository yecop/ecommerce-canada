<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageSwitcher extends Component
{
    public string $currentLocale;
    
    // Diccionario de idiomas disponibles
    public array $locales = [
        'en' => 'English',
        'es' => 'Español',
        'fr' => 'Français'
    ];

    public function mount()
    {
        // Inicializamos el componente con el idioma actual de la aplicación
        $this->currentLocale = App::getLocale();
    }

    public function changeLocale(string $locale)
    {
        // Validamos que el idioma solicitado exista en nuestro array
        if (array_key_exists($locale, $this->locales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
            $this->currentLocale = $locale;
            
            // Recargamos la página actual para que la traducción haga efecto globalmente
            return redirect(request()->header('Referer', '/'));
        }
    }

    public function render()
    {
        return view('livewire.public.language-switcher');
    }
}