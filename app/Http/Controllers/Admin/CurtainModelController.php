<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveCurtainModelRequest;
use App\Models\CurtainModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CurtainModelController extends Controller
{
    public function index(): View
    {
        return view('admin.models.index', [
            'models' => CurtainModel::query()->withCount('products')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.models.form', ['model' => new CurtainModel]);
    }

    public function store(SaveCurtainModelRequest $request): RedirectResponse
    {
        $model = CurtainModel::query()->create($request->validated());

        return redirect()->route('admin.models.edit', $model)->with('status', 'Modelo cadastrado.');
    }

    public function edit(CurtainModel $curtainModel): View
    {
        return view('admin.models.form', ['model' => $curtainModel]);
    }

    public function update(SaveCurtainModelRequest $request, CurtainModel $curtainModel): RedirectResponse
    {
        $curtainModel->update($request->validated());

        return redirect()->route('admin.models.edit', $curtainModel)->with('status', 'Modelo atualizado.');
    }
}
