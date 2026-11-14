<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'title' => "AI Consultant Agency | India's Enterprise AI & Automation Partner",
            'active' => 'home'
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'title' => "About Us | Bharat AI Foundry & AI Consultant Agency",
            'active' => 'about'
        ]);
    }

    public function services()
    {
        return view('pages.services.index', [
            'title' => "Enterprise AI Engineering & Consulting Services | AI Consultant Agency",
            'active' => 'services'
        ]);
    }

    public function serviceStrategy()
    {
        return view('pages.services.strategy', [
            'title' => "AI Strategy Consulting & Enterprise Transformation Roadmap",
            'active' => 'services'
        ]);
    }

    public function solutions()
    {
        return view('pages.solutions.index', [
            'title' => "Turnkey AI Solutions Built for Modern Enterprises | AI Consultant Agency",
            'active' => 'solutions'
        ]);
    }

    public function solutionCustomerSupport()
    {
        return view('pages.solutions.customer-support', [
            'title' => "Autonomous AI Customer Support & Omnichannel Intelligence",
            'active' => 'solutions'
        ]);
    }

    public function industries()
    {
        return view('pages.industries.index', [
            'title' => "Industry-Specific AI Solutions & Sovereign Enterprise Workflows",
            'active' => 'industries'
        ]);
    }

    public function industryHealthcare()
    {
        return view('pages.industries.healthcare', [
            'title' => "Clinical-Grade AI & Multimodal Intelligence for Healthcare & Life Sciences",
            'active' => 'industries'
        ]);
    }

    public function industryEcommerce()
    {
        return view('pages.industries.ecommerce', [
            'title' => "Hyper-Personalization, Search & Inventory AI for E-Commerce & Retail",
            'active' => 'industries'
        ]);
    }

    public function caseStudies()
    {
        return view('pages.case-studies.index', [
            'title' => "Proven Production Impact: Enterprise Case Studies & Portfolio",
            'active' => 'case-studies'
        ]);
    }

    public function caseStudyUnderwriting()
    {
        return view('pages.case-studies.underwriting', [
            'title' => "Case Study: Autonomous Financial Underwriting with Multi-Agent AI",
            'active' => 'case-studies'
        ]);
    }

    public function technology()
    {
        return view('pages.technology.index', [
            'title' => "Enterprise AI Architecture & Sovereign Technology Stack",
            'active' => 'technology'
        ]);
    }

    public function technologyLanggraph()
    {
        return view('pages.technology.langgraph', [
            'title' => "LangGraph Architecture: Stateful Multi-Agent Integration & Cyclic Graphs",
            'active' => 'technology'
        ]);
    }

    public function insights()
    {
        return view('pages.insights.index', [
            'title' => "AI Insights, Research & Enterprise Engineering Deep-Dives",
            'active' => 'insights'
        ]);
    }

    public function articleRagFail()
    {
        return view('pages.insights.rag-systems-fail', [
            'title' => "Why 80% of Enterprise RAG Systems Fail in Production (And How to Fix Them)",
            'active' => 'insights'
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'title' => "Contact Us & Book Free AI Architecture Consultation",
            'active' => 'contact'
        ]);
    }

    public function bookConsultation(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:100',
            'project_type' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ])->validate();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your AI Discovery Session request has been received. Our principal architect will contact you within 4 business hours.'
            ]);
        }

        return back()->with('success', 'Thank you! Your AI Discovery Session request has been received. Our principal architect will contact you within 4 business hours.');
    }

    public function submitContact(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:2000',
        ])->validate();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully. An enterprise consultant will get in touch with you shortly.'
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully. An enterprise consultant will get in touch with you shortly.');
    }

    public function privacyPolicy()
    {
        return view('pages.legal.privacy', [
            'title' => "Privacy Policy | Bharat AI Foundry & AI Consultant Agency",
            'active' => ''
        ]);
    }

    public function terms()
    {
        return view('pages.legal.terms', [
            'title' => "Terms of Engagement | Bharat AI Foundry & AI Consultant Agency",
            'active' => ''
        ]);
    }

    public function security()
    {
        return view('pages.legal.security', [
            'title' => "Data Security & Sovereign Compliance Policy",
            'active' => ''
        ]);
    }
}
