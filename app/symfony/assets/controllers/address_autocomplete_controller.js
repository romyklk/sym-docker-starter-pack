import { Controller } from '@hotwired/stimulus';


export default class extends Controller {
    static targets = [
        'address',
        'postalCode',
        'city',
        'country',
        'latitude',
        'longitude'
    ];

    static values = {
        country: String,
        latitude: Number,
        longitude: Number,
        mapsApiUrl: {
            type: String,
            default: '/api/config/maps-api-key'
        }
    };

    connect() {
        if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
            this.fetchApiKeyAndLoadMaps();
        } else {
            this.initializeAutocomplete();
        }
    }

    fetchApiKeyAndLoadMaps() {
        fetch(this.mapsApiUrlValue)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur lors de la récupération de la clé API');
                }
                return response.json();
            })
            .then(data => {
                if (data.key) {
                    this.loadGoogleMapsAPI(data.key);
                } else {
                    console.error('Clé API non trouvée dans la réponse');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
    }

    loadGoogleMapsAPI(apiKey) {
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places&callback=initGoogleMapsAutocomplete&loading=async`;
        script.async = true;
        script.defer = true;
        window.initGoogleMapsAutocomplete = () => {
            this.initializeAutocomplete();
        };

        script.onerror = () => {
            console.error('Erreur lors du chargement de l\'API Google Maps');
        };

        document.head.appendChild(script);
    }

    initializeAutocomplete() {
        if (typeof google === 'undefined' || typeof google.maps === 'undefined' || typeof google.maps.places === 'undefined') {
            console.warn('Google Maps Places API n\'est pas correctement chargée. L\'autocomplétion d\'adresse ne fonctionnera pas.');
            return;
        }

        try {
            this.autocomplete = new google.maps.places.Autocomplete(this.addressTarget, {
                types: ['address'],
                componentRestrictions: { country: 'fr' }
            });
            this.autocomplete.addListener('place_changed', () => this.placeSelected());
        } catch (error) {
            console.error('Erreur lors de l\'initialisation de l\'autocomplétion d\'adresse:', error);
        }
    }

    placeSelected() {
        const place = this.autocomplete.getPlace();

        if (!place.geometry) {
            return;
        }

        const latitude = place.geometry.location.lat();
        const longitude = place.geometry.location.lng();

        this.latitudeValue = latitude;
        this.longitudeValue = longitude;

        let streetNumber = '';
        let route = '';
        let postalCode = '';
        let city = '';
        let country = '';

        for (const component of place.address_components) {
            const componentType = component.types[0];

            switch (componentType) {
                case 'street_number':
                    streetNumber = component.long_name;
                    break;
                case 'route':
                    route = component.long_name;
                    break;
                case 'postal_code':
                    postalCode = component.long_name;
                    break;
                case 'locality':
                    city = component.long_name;
                    break;
                case 'country':
                    country = component.long_name;
                    this.countryValue = country;
                    break;
            }
        }

        const streetAddress = (streetNumber && route) ? `${streetNumber} ${route}` : route;

        if (streetAddress) {
            this.addressTarget.value = streetAddress;
        }

        if (this.hasPostalCodeTarget && postalCode) {
            this.postalCodeTarget.value = postalCode;
        }

        if (this.hasCityTarget && city) {
            this.cityTarget.value = city;
        }

        if (this.hasCountryTarget && country) {
            this.countryTarget.value = country;
        }

        if (this.hasLatitudeTarget && latitude) {
            this.latitudeTarget.value = latitude;
        }

        if (this.hasLongitudeTarget && longitude) {
            this.longitudeTarget.value = longitude;
        }

        this.dispatch('addressSelected', {
            detail: {
                address: streetAddress,
                postalCode,
                city,
                country,
                latitude,
                longitude
            }
        });
    }

    updateFullAddress(event) {
        const { address, postalCode, city } = event.detail;
        const fullAddress = `${address}, ${postalCode} ${city}`;
        this.addressTarget.value = fullAddress;
    }
}
