<?php

class Task
{

    private string $title;
    private bool $isDone;

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getisDone()
    {
        return $this->isDone;
    }

    public function setisDone($isDone)
    {
        $this->isDone = $isDone;
    }

    public function __construct($title)
    {
        $this->setTitle($title);
        $this->setisDone(false);
    }

    public function toggle()
    {
        if ($this->isDone == false) {
            $this->isDone = true;
        } else {
            $this->isDone = false;
        }
    }

    public function __toString()
    {
        return
            '<div class="d-flex justify-content-center mt-5 mb-5">
            <button type="button" class="btn btn-dark w-25 text-start"><i class="bi bi-check2 me-5"></i>' . $this->getTitle() . '</button>
            <button type="button" class="btn btn-danger ms-2">Supprimer</button>
        </div>';
    }
}
