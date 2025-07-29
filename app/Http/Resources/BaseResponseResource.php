<?php

namespace App\Http\Resources;

use App\Models\Coba2Model2;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseResponseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'message' => $this->resource['status'] === 'Success'
                ? 'Operation successful'
                : ($this->resource['status'] === 'error'
                    ? 'validasi Gagal'
                    : 'Operation Unsuccessfull'),

            'data' => $this->resource['status'] === 'Success'
                ? ($this->resource['data'] ?? Coba2Model2::all())
                : null,
        ];
    }


    public function withResponse($request, $response)
    {
        $response->setStatusCode($this['status'] === 'Success' ? $this['code'] ?? 200 : 201)->pretty();
    }
}
