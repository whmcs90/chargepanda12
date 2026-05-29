<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\RegistrationField;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use App\Models\UserMeta;
use App\Models\VerifyUser;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use ReCaptcha\ReCaptcha;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     * @throws ValidationException
     */
    protected function validator(array $data)
    {
        ch_verify_recaptcha();

        $rules = [
            'email'      => 'required|string|email|max:255|unique:users',
            'first_name' => 'required|string|regex:/^[a-zA-Z ]+$/u|max:255',
            'last_name'  => 'required|string|regex:/^[a-zA-Z ]+$/u|max:255',
            'password'   => 'required|string|min:6|confirmed',
        ];

        foreach (RegistrationField::active()->where('show_on_registration', true)->get() as $field) {
            if ($field->type === 'checkbox') {
                $rules["reg_fields.{$field->name}"] = $field->is_required ? 'required|accepted' : 'nullable';
            } else {
                $rules["reg_fields.{$field->name}"] = $field->is_required ? 'required|string|max:1000' : 'nullable|string|max:1000';
            }
        }

        if (setting('billing_on_registration', 'no') === 'yes') {
            $rules['phone_number']    = 'nullable|string|max:50';
            $rules['company_name']    = 'nullable|string|max:255';
            $rules['billing_address'] = 'nullable|string|max:255';
            $rules['billing_city']    = 'nullable|string|max:255';
            $rules['billing_zip']     = 'nullable|string|max:20';
            $rules['billing_country'] = 'nullable|exists:countries,id';
            $rules['billing_state']   = 'nullable|exists:states,id';
        }

        return Validator::make($data, $rules);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'email'             => $data['email'],
            'first_name'        => $data['first_name'],
            'last_name'         => $data['last_name'],
            'password'          => bcrypt($data['password']),
            'email_verified_at' => setting('email_verification', 'off') == 'off' ? now() : null,
        ]);

        $user->roles()->attach(Role::where('name', 'customer')->first());

        $customFields = $data['reg_fields'] ?? [];
        foreach ($customFields as $key => $value) {
            if ($value !== null && $value !== '') {
                UserMeta::create([
                    'user_id' => $user->id,
                    'key'     => $key,
                    'value'   => $value,
                ]);
            }
        }

        if (setting('billing_on_registration', 'no') === 'yes') {
            $billingFields = array_filter([
                'phone_number' => $data['phone_number'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'address'      => $data['billing_address'] ?? null,
                'city'         => $data['billing_city'] ?? null,
                'zip'          => $data['billing_zip'] ?? null,
                'country_id'   => $data['billing_country'] ?? null,
                'state_id'     => $data['billing_state'] ?? null,
            ]);

            if (!empty($billingFields)) {
                $billingFields['first_name'] = $data['first_name'];
                $billingFields['last_name']  = $data['last_name'];
                $billingFields['email']      = $data['email'];
                $user->billingAddress()->create($billingFields);
            }
        }

        return $user;
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        $registrationFields = RegistrationField::active()->where('show_on_registration', true)->get();

        $billingOnRegistration = setting('billing_on_registration', 'no') === 'yes';
        $countries = $billingOnRegistration ? Country::all()->pluck('name', 'id') : collect();

        return view('theme::pages.auth.register', compact('registrationFields', 'billingOnRegistration', 'countries'));
    }
}
