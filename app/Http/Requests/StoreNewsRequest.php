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

            'type' => [
                'required',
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

            'video_url' => [
                'required',
                'string',
                Rule::unique('create_news', 'video_url')->ignore($this->route('news')) // Add unique validation
            ],

            'source' => [
                'required',
                'string',
                Rule::unique('create_news', 'source')->ignore($this->route('news')) // Add unique validation
            ],

            'schedule_date_time' => 'required',
            'location_latitude' => 'required|numeric',
            'location_longitude' => 'required|numeric',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', // max size 2MB per image
        ];
    
        return $rules;
    }
    public function messages(): array
    {
        return [
            'language.required' => 'The language field is required.',
            'category.required' => 'The category field is required.',
            'author.required' => 'The author field is required.',
            'author.unique' => 'Author name has already been added.',
            'title.required' => 'The title field is required.',
            'title.unique' => 'Title name has already been added.',
            'description.required' => 'The description field is required.',
            'description.unique' => 'Description has already been added.',
            'video_url.required' => 'The Video URL field is required.',
            'video_url.unique' => 'Video URL has already been added.',
            'source.required' => 'The source field is required.',
            'source.unique' => 'Source has already been added.',
        ];
    }
    
}