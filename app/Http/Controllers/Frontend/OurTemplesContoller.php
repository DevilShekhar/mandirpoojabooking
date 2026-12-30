<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Temple;
use App\Models\TicketPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OurTemplesContoller extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('filter_options')) {
            if ($request->filter_options === 'states') {
                $states = DB::table('states')
                    ->where('country_id', $request->country_id)
                    ->orderBy('name')
                    ->get(['id', 'name']);
                return response()->json($states);
            }
            if ($request->filter_options === 'cities') {
                $cities = DB::table('cities')
                    ->where('state_id', $request->state_id)
                    ->orderBy('name')
                    ->get(['id', 'name']);
                return response()->json($cities);
            }
            return response()->json([], 400);
        }
        $countries = DB::table('countries')->orderBy('name')->get(['id', 'name']);
        $deities = DB::table('deities')->orderBy('name')->get(['id', 'name']);
        $getValidId = function ($value) {
            if ($value === null ||  $value === '' || !is_scalar($value) || !ctype_digit((string) $value) ||
                (int) $value <= 0 ) {
                return null;
            }
            return (int) $value;
        };
        $countryId = $getValidId($request->input('country_id'));
        $stateId = $getValidId($request->input('state_id'));
        $cityId = $getValidId($request->input('city_id'));
        $deityId = $getValidId($request->input('deity_id'));
        $search = trim((string) $request->input('search', ''));
        $query = Temple::with([
            'state:id,name',
            'district:id,name',
            'city:id,name',
        ])
        ->where('temples.status', 1);
        if ($countryId !== null) {
            $query->where('temples.country_id', $countryId);
        }
        if ($stateId !== null) {
            $query->where('temples.state_id', $stateId);
        }
        if ($cityId !== null) {
            $query->where('temples.city_id', $cityId);
        }
        if ($deityId !== null) {
            $query->whereHas('deities', function ($deityQuery) use ($deityId) {
                $deityQuery->where('deities.id', $deityId);
            });
        }
        if ($search !== '') {
            $query->where('temples.name', 'LIKE', '%' . $search . '%');
        }
        if ($request->boolean('verified')) {
            $query->where('temples.is_verified', 1);
        }
        $temples = $query->orderByDesc('temples.created_at')->paginate(12)->withQueryString();
        if ($request->ajax()) {
            $items = $temples->getCollection()->map(function ($temple) {
                return [
                    'id' => $temple->id,
                    'name' => $temple->name,
                    'slug' => $temple->slug,
                    'city' => $temple->city->name ?? '',
                    'state' => $temple->state->name ?? '',
                    'is_verified' => (bool) $temple->is_verified,
                    'image' => $temple->main_image
                        ? asset('storage/' . $temple->main_image)
                        : asset('assets/frontend/assets/images/temple-placeholder.jpg'),
                    'url' => route('frontend.our-temple.show', $temple->slug),
                ];
            });
            return response()->json([
                'temples' => $items,
                'pagination' => [
                    'current_page' => $temples->currentPage(),
                    'last_page' => $temples->lastPage(),
                    'total' => $temples->total(),
                    'from' => $temples->firstItem(),
                    'to' => $temples->lastItem(),
                ],
            ]);
        }
        return view('frontend.our-temples.index', compact(
            'temples',
            'countries',
            'deities'
        ));
    }

    public function show(Temple $temple)
    {
        abort_if($temple->status != 1, 404);
        $temple->load(['state','district','city',
            'pujas' => function ($query) {
                $query->where('status', 1)->with('creator:id,name')->latest();
            },
            'timingCategories' => function ($query) {
            $query->where('status', 1)
                ->with([
                    'timings' => function ($timingQuery) {
                        $timingQuery->where('status', 1)
                            ->orderByDesc('id');
                    },
                ])
                ->orderByDesc('id');
        },
        ]);
        $ticketPrices = TicketPrice::where('temple_id', $temple->id)
            ->where('status', 1)->get(['id','temple_id','ticket_type','type','min_age','max_age','price','status']);
        return view('frontend.our-temples.show', compact('temple','ticketPrices'));
    }
}