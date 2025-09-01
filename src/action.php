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

    public function __construct($title){
        $this->setTitle($title);
        $this->setisDone(false);
    }

    public function toggle(){
        if ($isDone = false) {
            $isDone = true;
        }
    }

    public function __toString()
    {
        $this->setTitle($title);
    }
}
