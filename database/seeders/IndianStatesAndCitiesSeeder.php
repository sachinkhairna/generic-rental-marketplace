<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;

class IndianStatesAndCitiesSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Andhra Pradesh' => [
                'code' => 'AP',
                'cities' => ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Tirupati', 'Rajahmundry']
            ],
            'Arunachal Pradesh' => [
                'code' => 'AR',
                'cities' => ['Itanagar', 'Tawang', 'Pasighat', 'Naharlagun']
            ],
            'Assam' => [
                'code' => 'AS',
                'cities' => ['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tezpur']
            ],
            'Bihar' => [
                'code' => 'BR',
                'cities' => ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia']
            ],
            'Chhattisgarh' => [
                'code' => 'CG',
                'cities' => ['Raipur', 'Bilaspur', 'Durg', 'Bhilai', 'Korba', 'Rajnandgaon']
            ],
            'Goa' => [
                'code' => 'GA',
                'cities' => ['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda']
            ],
            'Gujarat' => [
                'code' => 'GJ',
                'cities' => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Junagadh']
            ],
            'Haryana' => [
                'code' => 'HR',
                'cities' => ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Karnal', 'Hisar', 'Rohtak']
            ],
            'Himachal Pradesh' => [
                'code' => 'HP',
                'cities' => ['Shimla', 'Dharamshala', 'Manali', 'Kullu', 'Solan', 'Mandi']
            ],
            'Jharkhand' => [
                'code' => 'JH',
                'cities' => ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro', 'Hazaribagh', 'Deoghar']
            ],
            'Karnataka' => [
                'code' => 'KA',
                'cities' => ['Bengaluru', 'Mysuru', 'Mangaluru', 'Hubli', 'Belagavi', 'Kalaburagi', 'Davangere']
            ],
            'Kerala' => [
                'code' => 'KL',
                'cities' => ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam', 'Kannur']
            ],
            'Madhya Pradesh' => [
                'code' => 'MP',
                'cities' => ['Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Dewas']
            ],
            'Maharashtra' => [
                'code' => 'MH',
                'cities' => ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Aurangabad', 'Thane', 'Kolhapur', 'Solapur', 'Navi Mumbai']
            ],
            'Manipur' => [
                'code' => 'MN',
                'cities' => ['Imphal', 'Churachandpur', 'Thoubal']
            ],
            'Meghalaya' => [
                'code' => 'ML',
                'cities' => ['Shillong', 'Tura', 'Jowai']
            ],
            'Mizoram' => [
                'code' => 'MZ',
                'cities' => ['Aizawl', 'Lunglei', 'Champhai']
            ],
            'Nagaland' => [
                'code' => 'NL',
                'cities' => ['Kohima', 'Dimapur', 'Mokokchung']
            ],
            'Odisha' => [
                'code' => 'OD',
                'cities' => ['Bhubaneswar', 'Cuttack', 'Rourkela', 'Puri', 'Sambalpur', 'Berhampur']
            ],
            'Punjab' => [
                'code' => 'PB',
                'cities' => ['Ludhiana', 'Amritsar', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali']
            ],
            'Rajasthan' => [
                'code' => 'RJ',
                'cities' => ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Ajmer', 'Bikaner', 'Alwar']
            ],
            'Sikkim' => [
                'code' => 'SK',
                'cities' => ['Gangtok', 'Namchi', 'Gyalshing']
            ],
            'Tamil Nadu' => [
                'code' => 'TN',
                'cities' => ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Tirunelveli', 'Vellore','Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Khammam']
            ],
            'Tripura' => [
                'code' => 'TR',
                'cities' => ['Agartala', 'Dharmanagar', 'Udaipur']
            ],
            'Uttar Pradesh' => [
                'code' => 'UP',
                'cities' => ['Lucknow', 'Kanpur', 'Agra', 'Varanasi', 'Noida', 'Prayagraj', 'Meerut', 'Ghaziabad', 'Bareilly']
            ],
            'Uttarakhand' => [
                'code' => 'UK',
                'cities' => ['Dehradun', 'Haridwar', 'Rishikesh', 'Nainital', 'Haldwani', 'Roorkee']
            ],
            'West Bengal' => [
                'code' => 'WB',
                'cities' => ['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Darjeeling', 'Kharagpur']
            ],
            // Union Territories
            'Delhi' => [
                'code' => 'DL',
                'cities' => ['New Delhi', 'North Delhi', 'South Delhi', 'East Delhi', 'West Delhi', 'Central Delhi']
            ],
            'Chandigarh' => [
                'code' => 'CH',
                'cities' => ['Chandigarh']
            ],
            'Puducherry' => [
                'code' => 'PY',
                'cities' => ['Puducherry', 'Karaikal', 'Yanam', 'Mahe']
            ],
            'Jammu and Kashmir' => [
                'code' => 'JK',
                'cities' => ['Srinagar', 'Jammu', 'Anantnag', 'Baramulla']
            ],
            'Ladakh' => [
                'code' => 'LA',
                'cities' => ['Leh', 'Kargil']
            ],
            'Andaman and Nicobar Islands' => [
                'code' => 'AN',
                'cities' => ['Port Blair', 'Havelock', 'Diglipur']
            ],
            'Dadra and Nagar Haveli and Daman and Diu' => [
                'code' => 'DN',
                'cities' => ['Daman', 'Silvassa', 'Diu']
            ],
            'Lakshadweep' => [
                'code' => 'LD',
                'cities' => ['Kavaratti', 'Agatti', 'Amini']
            ]
        ];

        foreach ($data as $stateName => $stateData) {
            // 👇 updateOrCreate वापरल्यामुळे जर State आधीच असेल तर तो Update होईल, नसेल तर Create होईल
            $state = State::updateOrCreate(
                ['code' => $stateData['code']], // Unique identifier for State
                ['name' => $stateName]
            );

            foreach ($stateData['cities'] as $cityName) {
                // 👇 State ID आणि City Name च्या combination वर updateOrCreate
                City::updateOrCreate(
                    [
                        'state_id' => $state->id,
                        'name' => $cityName
                    ],
                    ['name' => $cityName] // Data to update/create
                );
            }
        }

        $this->command->info('✅ Indian States and Cities seeded successfully!');
    }
}
