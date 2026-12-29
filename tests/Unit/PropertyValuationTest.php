<?php

namespace Tests\Unit;

use App\Support\{ListingMatch,PropertyValuation};
use PHPUnit\Framework\TestCase;

class PropertyValuationTest extends TestCase
{
    private function offer($id,$amount)
    {
        return (object)[
            'id'=>$id,'title'=>'آپارتمان با آسانسور و تراس','category_id'=>2,'city_id'=>1,'amount'=>$amount,
            'agreement_amount'=>false,'is_request'=>false,'url'=>'listing-'.$id,'lat'=>38.14,'lng'=>48.09,
            'info'=>collect([(object)['key'=>'area','value'=>'۱۰۰ متر مربع'],(object)['key'=>'rooms','value'=>'۲ اتاق']]),
        ];
    }

    public function test_nearby_prices_ignore_outlier_and_subject_asking_price()
    {
        $target = ['city_id'=>1,'category_id'=>2,'area'=>100,'amount'=>6000000000,'lat'=>38.14,'lng'=>48.09];
        $samples = [];
        foreach ([49,50,51,900] as $i=>$amount) {
            $samples[] = PropertyValuation::neighbor($target,$this->offer($i+1,$amount*100000000));
        }
        $result = PropertyValuation::predict($target,$samples);
        $this->assertCount(3,$result['samples']);
        $this->assertEquals(5000000000,$result['estimate']);
        $this->assertEquals(20,$result['delta']);
        $this->assertNull(PropertyValuation::predict($target,array_slice($samples,0,2))['estimate']);
    }

    public function test_market_exclusions_and_city_fallback()
    {
        $target = ['id'=>10,'city_id'=>1,'category_id'=>2,'area'=>100,'lat'=>38.14,'lng'=>48.09];
        foreach (['id'=>10,'lat'=>38.9,'lng'=>null,'city_id'=>3,'category_id'=>5,'is_request'=>true,'agreement_amount'=>true,'url'=>'estate-demo-1'] as $key=>$value) {
            $ad = $this->offer(1,5000000000);
            $ad->$key = $value;
            $this->assertNull(PropertyValuation::neighbor($target,$ad),$key);
        }
        unset($target['lat'],$target['lng']);
        $this->assertNull(PropertyValuation::neighbor($target,$this->offer(1,5000000000))['distance']);
    }

    public function test_persian_buyer_preferences_and_structured_override()
    {
        $lead = (object)['district'=>null,'rooms'=>null,'min_budget'=>null,'max_budget'=>null,'min_area'=>null,'max_area'=>null,
            'requirements'=>'دوخوابه ۱۰۰ متر با آسانسور و بالکن تا ۴ میلیارد تومان'];
        $ad = $this->offer(1,5000000000);
        $match = ListingMatch::score($ad,$lead);
        $this->assertSame(['بودجه'],$match['missing']);
        $this->assertContains('تراس',$match['matched']);
        $lead->max_budget = 5000000000;
        $this->assertSame(100,ListingMatch::score($ad,$lead)['score']);
        $ad->title = 'آپارتمان بدون آسانسور با تراس';
        $this->assertSame(['آسانسور'],ListingMatch::score($ad,$lead)['missing']);
    }
}
