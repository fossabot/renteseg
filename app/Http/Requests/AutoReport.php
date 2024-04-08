<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
class AutoReport extends FormRequest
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
        ];
    }

    public function messages()
    {

        return[
            'idProceso.required'=>'RENRC000044',
            'idProceso.digits'=>'RENRC000045',
            'idProceso.numeric'=>'RENRC000047',
            'fechaMensaje.required'=>'RENRC000036',
            'fechaMensaje.digits'=>'RENRC000037',
            'fechaMensaje.string'=>'RENRC000039',
            'codigoMensaje.required'=>'RENRC000040',
            'codigoMensaje.digits'=>'RENRC000041',
            'imei.required'=>'RENRC000354',
            'imei.digits'=>'RENRC000355',
            'imei.numeric'=>'RENRC000357',
            'accion.required'=>'RENRC000122',
            'accion.max'=>'RENRC000119',
            'accion.string'=>'RENRC000121',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        // return json_encode([
        //     "codigo" => 0,
        //     "mensaje" => $validator->errors(),
        // ]);
        //dd(Arr::flatten(json_decode($validator->errors())));
        $request=$this->request->all();
        $onlyKeys = Arr::flatten(json_decode($validator->errors())); // Retorna todos los values de un array
        $response=[
            "fechaMensaje" => $request['fechaMensaje'],
            "codigoMensaje" => $request['codigoMensaje'],
            "idProceso" => $request['idProceso'],
            "codigoRechazo" => $onlyKeys[0]
        ];
        // dd($response);
        $response = new Response( $response, 400);
        throw new ValidationException($validator, $response);
    }
}
