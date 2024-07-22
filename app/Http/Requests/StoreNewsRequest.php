<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class StoreNewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'language' => [
                'required',
            ],
            
            'category' => [
                'required',
            ],

            'author' => [
                'required',
                'string',
                Rule::unique('create_news', 'author')->ignore($this->route('news')) // Add unique validation
            ],

            'title' => [
                'required',
                'string',
                Rule::unique('create_news', 'title')->ignore($this->route('news')) // Add unique validation
            ],

            'description' => [
                'required',
                'string',
                Rule::unique('create_news', 'description')->ignore($this->route('news')) // Add unique validation
            ],
        ];
    
        return $rules;
    }
    public function messages(): array
    {
        return [
            'language.required' => 'The language field is required.',
            'category.required' => 'The category field is required.',
            'author.required' => 'The author field is required.',
            'minutes_to_read.required' => 'The Minutes to Read field is required.',
            'title.required' => 'Title field is required.',
            'title.unique' => 'Title name has already been added.',
            'description.required' => 'The description field is required.',
            'description.unique' => 'description has already been added.',
        ];
    }
    
}