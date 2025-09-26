<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'description' => 'required',
            'address' => 'required',
            'phone' => 'required|min:8',
            'email' => 'required|email',
            'facebook' => 'required',
            'twitter' => 'required',
            'instagram' => 'required' ,
            'youtube' => 'required',
            'tiktok' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'أدخل أسم الموقع',
            'description.required' => 'أدخل وصف للموقع',
            'email.required' => 'أدخل البريد الالكتروني',
            'address.required' => 'أدخل العنوان الخاص بالموقع',
            'phone.required' => 'أدخل رقم التليفون',
            'facebook.required' => 'أدخل رابط الفيس بوك',
            'twitter.required' => 'أدخل رابط التويتر',
            'instagram.required' => 'أدخل رابط الانستجرام',
            'youtube.required' => 'أدخل قناة اليوتيوب',
            'tiktok.required' => 'أدخل حساب التيك توك',
        ];
    }
}
