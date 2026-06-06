<?php


namespace App\Helpers;


use App\Traits\ResponseUtil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

//use Response;


class APIRequest extends FormRequest
{
    use ResponseUtil;
    /**
     * Get the proper failed validation response for the request.
     *
     * @param array $errors
     *
     * @return Response
     */
    public function response(array $errors)
    {
//        $messages = implode(' ', Arr::flatten($errors));

        return Response::json($errors, 400);
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $ara=$this->makeError( 'Validation Error',$validator->errors()->toArray());
        $response = new Response($ara, 200);
        throw new ValidationException($validator, $response);

    }
}
