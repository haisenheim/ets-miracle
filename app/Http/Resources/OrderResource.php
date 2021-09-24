<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'fournisseur'=>new FournisseurListResource($this->fournisseur),
            'owner'=>$this->client,
            'caissier'=>$this->user,
            'total'=>$this->total,
            'lines'=>OrderLineResource::collection($this->lignes),
        ];
    }
}
