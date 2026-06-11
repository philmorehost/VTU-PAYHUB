<?php
interface VTUProviderInterface {
    public function purchaseAirtime($network, $amount, $phone);
    public function purchaseData($network, $plan_id, $phone);
    public function payUtility($service, $amount, $meter_no);
}

class DataGiftingProvider implements VTUProviderInterface {
    private $api_key;
    public function __construct($api_key) { $this->api_key = $api_key; }

    public function purchaseAirtime($network, $amount, $phone) {
        return ['status' => 'success', 'message' => 'Airtime purchase successful via DataGifting'];
    }

    public function purchaseData($network, $plan_id, $phone) {
        return ['status' => 'success', 'message' => 'Data purchase successful via DataGifting'];
    }

    public function payUtility($service, $amount, $meter_no) {
        return ['status' => 'success', 'message' => 'Utility payment successful via DataGifting'];
    }
}

class ClubKonnectProvider implements VTUProviderInterface {
    private $api_key;
    public function __construct($api_key) { $this->api_key = $api_key; }
    public function purchaseAirtime($network, $amount, $phone) { return ['status' => 'success', 'message' => 'Airtime via ClubKonnect']; }
    public function purchaseData($network, $plan_id, $phone) { return ['status' => 'success', 'message' => 'Data via ClubKonnect']; }
    public function payUtility($service, $amount, $meter_no) { return ['status' => 'success', 'message' => 'Utility via ClubKonnect']; }
}

class VTPassProvider implements VTUProviderInterface {
    private $api_key;
    public function __construct($api_key) { $this->api_key = $api_key; }
    public function purchaseAirtime($network, $amount, $phone) { return ['status' => 'success', 'message' => 'Airtime via VTPass']; }
    public function purchaseData($network, $plan_id, $phone) { return ['status' => 'success', 'message' => 'Data via VTPass']; }
    public function payUtility($service, $amount, $meter_no) { return ['status' => 'success', 'message' => 'Utility via VTPass']; }
}

class ServiceManager {
    private $provider;

    public function __construct(VTUProviderInterface $provider) {
        $this->provider = $provider;
    }

    public function route($type, $params) {
        // Here logic for failover or specific routing can be added
        switch($type) {
            case 'airtime':
                return $this->provider->purchaseAirtime($params['network'], $params['amount'], $params['phone']);
            case 'data':
                return $this->provider->purchaseData($params['network'], $params['plan_id'], $params['phone']);
            case 'utility':
                return $this->provider->payUtility($params['service'], $params['amount'], $params['meter_no']);
            default:
                return ['status' => 'failed', 'message' => 'Invalid service type'];
        }
    }
}
