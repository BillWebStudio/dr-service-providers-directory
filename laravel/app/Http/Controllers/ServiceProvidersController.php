<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\ServiceProvider;
use App\Models\Category;

class ServiceProvidersController extends Controller
{
    public function index()
    {
        $query = ServiceProvider::with('category')
            ->orderBy('name', 'asc');

        $search = request()->all();

        $query = $this->_searchParams($query, $search);

        $serviceProviders = $query->paginate(20)->withQueryString();

        return Inertia::render('ServiceProviders/Index', [
            'serviceProviders' => $serviceProviders,
            'categories' => fn () => Category::select('id', 'title')->orderBy('title', 'asc')->get(),
            ...$search
        ]);
    }


    private function _searchParams($query, $search = [])
    {
        if (!empty($search['s'])) {
            $query->where('name', 'LIKE', "%{$search['s']}%");
        }

        if (isset($search['category_id'])) {
            $query->where('category_id', $search['category_id']);
        }

        return $query;
    }


    public function profile(int $id)
    {
        $serviceProvider = ServiceProvider::with('category')
            ->findOrFail($id);

        return Inertia::render('ServiceProviders/Profile', compact('serviceProvider'));
    }


}
