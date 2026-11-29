<?php

namespace App\Http\Requests;

class UpdateWisataRequest extends StoreWisataRequest
{
    public function rules(): array
    {
        return parent::rules();
    }
}