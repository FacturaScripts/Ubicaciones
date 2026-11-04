<?php
/**
 * This file is part of Ubicaciones plugin for FacturaScripts.
 * FacturaScripts Copyright (C) 2015-2026 Carlos Garcia Gomez <carlos@facturascripts.com>
 * Ubicaciones    Copyright (C) 2019-2026 Jose Antonio Cuello Principal <yopli2000@gmail.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */
namespace FacturaScripts\Plugins\Ubicaciones\Extension\Controller;

use Closure;
use FacturaScripts\Core\Tools;
use FacturaScripts\Core\Where;
use FacturaScripts\Dinamic\Model\CodeModel;

/**
 * Controller to list the items in the List Product controller
 *
 * @author Jose Antonio Cuello Principal <yopli2000@gmail.com>
 *
 * @property CodeModel $codeModel
 * @method addView(string $viewName, string $model, string $title, string $icon)
 */
class ListProducto
{
    /**
     * Load views
     */
    public function createViews(): Closure
    {
        return function (): void {
            $this->createViewVariantLocations();
        };
    }

    /**
     * Add and configure Variant Location list view
     *
     * @return Closure
     */
    public function createViewVariantLocations(): Closure
    {
        return function ($viewName = 'ListVariantLocation'): void {
            $this->addView($viewName, 'Join\VariantLocation', 'locations', 'fa-solid fa-search-location')
                // SETTINGS
                ->setSettings('btnNew', false)
                ->setSettings('btnDelete', false)
                ->setSettings('checkBoxes', false)
                // SEARCH & ORDER
                ->addSearchFields(['aisle', 'rack', 'shelf', 'drawer'])
                ->addOrderBy(['codewarehouse', 'aisle', 'rack', 'shelf', 'drawer'], 'warehouse')
                ->addOrderBy(['aisle', 'rack', 'shelf', 'drawer', 'codewarehouse'], 'location')
                // FILTERS
                ->addFilterSelect('warehouse', 'warehouse', 'codewarehouse', CodeModel::all('almacenes', 'codalmacen', 'nombre'))
                ->addFilterSelect('aisle', 'aisle', 'aisle', CodeModel::all('locations', 'aisle', 'aisle'))
                ->addFilterSelectWhere('type', [
                    ['label' => Tools::trans('type'), 'where' => []],
                    ['label' => Tools::trans('storage'), 'where' => [ Where::eq('locations.storagetype', 0)]],
                    ['label' => Tools::trans('picking'), 'where' => [Where::eq('locations.storagetype', 1)]],
                ])
                ->addFilterSelectWhere('status', [
                    ['label' => Tools::trans('status'), 'where' => []],
                    ['label' => Tools::trans('not-blocked'), 'where' => [Where::eq('COALESCE(productos.bloqueado, false)', false)]],
                    ['label' => Tools::trans('blocked'), 'where' => [Where::eq('COALESCE(productos.bloqueado, false)', true)]],
                ])
                ->addFilterAutocomplete('product', 'product', 'productos.referencia', 'productos', 'referencia', 'descripcion')
                ->addFilterAutocomplete('reference', 'reference', 'reference', 'Variante', 'referencia', 'referencia');
        };
    }
}
