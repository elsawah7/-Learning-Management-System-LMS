<?php

namespace App\Repositories;

use App\Traits\FileUploadTrait;
use App\Models\Slider;

class SliderRepository
{
    use FileUploadTrait;

    public function saveSlider(array $data, $image)
    {
        $slider = new Slider();
        if ($image) {
            $data['image'] = $this->uploadFile($image, 'slider', $slider->image);
        }
        $slider->create($data);
        return $slider;
    }
    public function getAllSliders()
    {
        return Slider::latest()->get();;
    }
    public function getSliderById($id)
    {
        return Slider::findOrFail($id);
    }
    public function updateSlider($id, $data, $image)
    {
        $slider = $this->getSliderById($id);
        if ($image) {
            $data['image'] = $this->uploadFile($image, 'slider', $slider->image);
        }
        $slider->update($data);
        return $slider;
    }
    public function deleteSlider($id)
    {
        $slider = $this->getSliderById($id);
        if ($slider->image) {
            $imagePath = public_path(parse_url($slider->image, PHP_URL_PATH));
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $slider->delete();
    }
}
