<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TinTucRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tin = $this->route('tin');
        $id = is_object($tin) ? $tin->id : $tin;

        return [
            'tieude' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', "unique:tin_tucs,slug,{$id}"],
            'tomtat' => ['nullable', 'string', 'max:300'],
            'noidung' => ['required', 'string'],
            'ngaydang' => ['nullable', 'date'],
            'danhmuc_id' => ['nullable', 'exists:danh_mucs,id'],
            'danh_muc_id' => ['nullable', 'exists:danh_mucs,id'],
            'trang_thai' => ['nullable', 'in:draft,published'],
            'hinhanh_up' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'tieude.required' => 'Tiêu đề bắt buộc.',
            'tieude.max' => 'Tiêu đề tối đa 200 ký tự.',
            'slug.alpha_dash' => 'Slug chỉ gồm chữ, số, gạch ngang, gạch dưới.',
            'slug.unique' => 'Slug đã tồn tại.',
            'tomtat.max' => 'Tóm tắt tối đa 300 ký tự.',
            'noidung.required' => 'Nội dung bắt buộc.',
            'trang_thai.in' => 'Trạng thái không hợp lệ.',
            'hinhanh_up.image' => 'Tệp phải là ảnh.',
            'hinhanh_up.mimes' => 'Định dạng ảnh cho phép: jpg, jpeg, png, webp.',
            'hinhanh_up.max' => 'Kích thước ảnh tối đa 2MB.',
        ];
    }
}
