<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MealController extends Controller
{
    // الوجبات
    private function getMeals()
    {
        return [
            ['id' => 1, 'name' => 'منسف', 'category' => 'main', 'price' => 65, 'time' => 40, 'description' => 'رز ولحم ولبن جميد'],
            ['id' => 2, 'name' => 'مسخن', 'category' => 'main', 'price' => 50, 'time' => 30, 'description' => 'خبز طابون ودجاج وبصل وسماق'],
            ['id' => 3, 'name' => 'مقلوبة', 'category' => 'main', 'price' => 45, 'time' => 35, 'description' => 'رز وباذنجان وزهرة ودجاج'],
            ['id' => 4, 'name' => 'مشاوي مشكلة', 'category' => 'main', 'price' => 80, 'time' => 25, 'description' => 'كباب وشقف وشيش طاووق'],
            ['id' => 5, 'name' => 'ليمون ونعنع', 'category' => 'drinks', 'price' => 10, 'time' => 5, 'description' => 'عصير ليمون مع نعنع'],
            ['id' => 6, 'name' => 'كنافة نابلسية', 'category' => 'sweets', 'price' => 15, 'time' => 10, 'description' => 'كنافة بالجبنة'],
        ];
    }

    // التصنيفات
    private function getCategories()
    {
        return [
            'main' => 'أطباق رئيسية',
            'drinks' => 'مشروبات',
            'sweets' => 'حلويات',
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meals = $this->getMeals();
        $categories = $this->getCategories();

        return view('meals.index', compact('meals', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $meal = null;

        foreach ($this->getMeals() as $item) {
            if ($item['id'] == $id) {
                $meal = $item;
            }
        }

        if ($meal == null) {
            abort(404);
        }

        $categories = $this->getCategories();

        return view('meals.show', compact('meal', 'categories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // وجبات تصنيف معين
    public function category($name)
    {
        $meals = [];

        foreach ($this->getMeals() as $item) {
            if ($item['category'] == $name) {
                $meals[] = $item;
            }
        }

        $categories = $this->getCategories();

        return view('meals.index', compact('meals', 'categories'));
    }
}
