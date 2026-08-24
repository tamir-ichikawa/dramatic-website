"use client";
import { useEffect } from "react";
export function MotionLayer(){useEffect(()=>{const els=[...document.querySelectorAll(".reveal")];const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add("is-visible");io.unobserve(e.target)}}),{threshold:.12});els.forEach(e=>io.observe(e));return()=>io.disconnect()},[]);return null}
