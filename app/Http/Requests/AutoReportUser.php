<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
class AutoReportUser extends FormRequest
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
            'idProceso'=>'required|digits:20|numeric',
            'fechaMensaje'=>'required|digits:14|string',
            'codigoMensaje'=>'required|digits:3',
            'imei'=>'required|digits:15|numeric',
            'accion'=>'required|max:1|string',
            'accionServicio'=>'required|max:3|min:3|string'
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        // return json_encode([
        //     "codigo" => 0,
        //     "mensaje" => $validator->errors(),
        // ]);
        dump($validator->errors());exit;
        $response = new Response(['error' => $validator->errors()], 422);
        throw new ValidationException($validator, $response);
    }
}
