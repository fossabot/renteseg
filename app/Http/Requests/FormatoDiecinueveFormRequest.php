<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
class FormatoDiecinueveFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fec_hor'=>'required|digits:14|date_format:Ymdhis|string',
            'codigo_mensaje'=>'required',
            'num_secuencial_renteseg'=>'required',
            'num_servicio'=>'nullable|digits:9|numeric',
            'imei'=>'required|digits:15|numeric',
            'fec_hor_blo_des'=>'required|digits:14|date_format:Ymdhis|string',
            'motivo_blo_des_equi'=>'nullable|string|min:3|max:3',
            'fec_hor_suspension'=>'nullable|digits:14|date_format:Ymdhis|string',
            'motsupension_reactservicio'=>'nullable|string|min:3|max:3',
        ];
    }

            // esta funcion es un apartir de laravel 8  anula la funcion por defecto y la sobre escribe para respode el json que queremos con los errores
            protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
            {
                $response = new Response(['error' => $validator->errors()], 422);
                throw new ValidationException($validator, $response);
            }
}
