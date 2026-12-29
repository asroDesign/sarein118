<?php

namespace App\Http\Controllers;

use App\Models\Advertising;
use App\Models\Category;
use App\Models\CategoryFormOption;
use App\Models\City;
use App\Models\Property;
use App\Models\Province;
use App\Models\Type;
use Illuminate\Http\Request;

class PossibilitiesController extends Controller
{
    public function getProvinces()
    {
        return response()->json(Province::orderBy('title','ASC')->select(['title','id'])->get());
    }
    public function getCities(Request $request)
    {
        $cities=City::where('province_id',$request['province_id'])->select(['title','id'])->orderBy('title','ASC')->get();
        return response()->json($cities);
    }
    public function getProperties(Request $request)
    {
        $formOptions=CategoryFormOption::with('form_option')->where('category_id',$request['category_id'])->get();
        $property=Property::where(['category_id'=>$request['category_id'],'status'=>1])->orderBy('title','ASC')->get();
        return response()->json([
            'formOptions'  => $formOptions,
            'property'     => $property
        ]);
    }
    public function getTypes(Request $request)
    {
        return response()->json(Type::market()->orderBy('title','ASC')->paginate());
    }
    public function getCategries()
    {
        return response()->json(Category::orderBy('title','ASC')->paginate());
    }
    public function getADS(Request $request)
    {
        return response()->json(Advertising::getDate($request->all()));
    }
    public function get_a_ads(Request $request)
    {
        $ads=Advertising::published()->with(['type','category','info','gallery','province','city'])->where('id',$request['ads_id'])->firstOrFail();
        return response()->json($ads);
    }
}
