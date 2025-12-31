<?php

namespace App\Services;

use App\Repositories\SliderRepository;
use Nette\Utils\Image;

class SliderService


{
    protected $sliderRepository;
    public function __construct(SliderRepository $sliderRepository)
    {
        $this->sliderRepository = $sliderRepository;
    }

    public function saveSlider(array $data, $image = null)
    {
        $this->sliderRepository->saveSlider($data, $image);
    }
    public function getAllSliders()
    {
        return $this->sliderRepository->getAllSliders();
    }
    public function getSliderById($id)
    {
        return $this->sliderRepository->getSliderById($id);
    }

    public function updateSlider($id, array $data, $image = null)
    {
        $this->sliderRepository->updateSlider($id, $data, $image);
    }
    public function deleteSlider($id)
    {
        $this->sliderRepository->deleteSlider($id);
    }
}
