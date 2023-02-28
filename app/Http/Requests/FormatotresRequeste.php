<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\JsonResponse;

class FormatotresRequeste extends FormRequest
{
/*     protected $redirectRoute = '/'; */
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
        //reglas para la valdidacion de datos
        return [
            'fec_hor_men'=>'required|digits:14|string',
            'codigo_mensaje'=>'required|digits:3',
            'num_secuencial_renteseg'=>'required',
            'num_servicio' => 'required|digits:9|numeric',
            'imsi' => 'required|digits:15|numeric',
            'imei' => 'required|digits:15|numeric',
            'medio_reporte' => 'required|digits:1|numeric|min:1|max:4',
            'num_servicio_reporta' => 'required_if:medio_reporte,1|nullable|digits:9|numeric',
            'fuente_reporte' => 'required|digits:1|numeric|min:1|max:4',
            'motivo_reporte' => 'required|string|max:1',
            'codigo_reporte' => 'required_if:motivo_reporte,"S","P","F"|nullable|alpha_num|size:20',
            'fec_hor_rep' => 'required|digits:14|string',
            'nombres_usuario' => 'required|string|max:60',
            'apepaterno_usuario' => 'required|string|max:40',
            'apematerno_usuario' => 'required|string|max:40',
            'tipo_doc_legal' => 'required|digits:1|numeric|min:1|max:5',
            'numdocumento' => 'required|string|max:20',
        ];
    }


        // esta funcion es un apartir de laravel 8  anula la funcion por defecto y la sobre escribe para respode el json que queremos con los errores
        protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
            {
  /*               return json_encode([
                    "codigo" => 0,
                    "mensaje" => $validator->errors(),
                ]); */
                $response = new Response(['error' => $validator->errors()], 422);
                throw new ValidationException($validator, $response);
            }
}


