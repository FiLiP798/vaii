<?php

namespace App\Controllers;

use App\Models\Airport;
use App\Models\Airline;
use App\Models\Flight;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProfilesController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return in_array($action, ['index', 'view'], true) || $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        return $this->html(['profiles' => User::getAll('is_public = 1', [], orderBy: 'nickname ASC')]);
    }

    public function view(Request $request): Response
    {
        $nickname = mb_strtolower(trim((string)$request->get('nickname')), 'UTF-8');
        $profile = User::getAll('nickname = ?', [$nickname], limit: 1)[0] ?? null;
        if ($profile === null || (!(bool)$profile->is_public && (!$this->user->isLoggedIn() || (int)$this->user->getId() !== (int)$profile->id))) {
            return $this->html(['message' => 'Tento profil nie je dostupný.'], 'private');
        }
        $flights = Flight::getAll('owner_id = ?', [(int)$profile->id], orderBy: 'flight_date DESC, id DESC');
        $airports = Airport::getAll();
        $airlines = Airline::getAll();
        $airportMap = []; $airlineMap = [];
        foreach ($airports as $airport) { $airportMap[(string)$airport->id] = $airport; }
        foreach ($airlines as $airline) { $airlineMap[(string)$airline->id] = $airline; }
        return $this->html([
            'profile' => $profile, 'flights' => $flights,
            'flightCount' => count($flights),
            'totalDistance' => array_sum(array_map(static fn($flight) => (int)($flight->distance_km ?? 0), $flights)),
            'airportMap' => $airportMap, 'airlineMap' => $airlineMap,
        ]);
    }

    public function settings(Request $request): Response
    {
        $profile = User::getOne($this->user->getId());
        if ($request->isPost() && $profile) {
            $profile->is_public = $request->post('is_public') === '1' ? 1 : 0;
            $profile->save();
            $this->app->getSession()->set(\App\Configuration::IDENTITY_SESSION_KEY, new \App\Auth\UserIdentity((int)$profile->id, $profile->nickname, (bool)$profile->is_public, $profile->role));
            return $this->redirect($this->url('profiles.settings'));
        }
        return $this->html(['profile' => $profile]);
    }
}
