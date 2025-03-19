<?php

namespace Riftweb\Form\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\ViewErrorBag;
use Riftweb\Form\Mappings\RiftFormMethodMapping;

class RiftFormComponent extends Component
{
    public string $formMethod;
    public ?string $laravelMethod;
    protected RiftFormMethodMapping $riftFormMethodMapping;

    public function __construct(
        public string $url,
        public string $action,
        public string $type,
        public string $id = '',
        public string $classes = ''
    ) {
        $this->riftFormMethodMapping = app(RiftFormMethodMapping::class);

        $this->action = $this->riftFormMethodMapping
            ->normalizeAction(strtoupper($this->action));

        $this->formMethod = $this->riftFormMethodMapping
            ->getFormMethodFromAction($this->action);

        $this->laravelMethod = $this->riftFormMethodMapping
            ->getLaravelMethodFromAction($this->action);

        $this->action = strtolower($this->action);
    }

    public function render()
    {
        return view('rift-form-component::components.rift-form-component');
    }
}