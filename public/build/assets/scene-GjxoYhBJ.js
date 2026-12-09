import{T as I,a as ut,V as q,G as Y,R as ae,P as Mt,M as ht}from"./Mesh-uU8OXhrh.js";const ie=new ut,re=new q,ce=new q;class le extends I{constructor(t,{near:r=.1,far:o=100,fov:e=45,aspect:y=1,left:z,right:g,bottom:d,top:n,zoom:l=1}={}){super(),Object.assign(this,{near:r,far:o,fov:e,aspect:y,left:z,right:g,bottom:d,top:n,zoom:l}),this.projectionMatrix=new ut,this.viewMatrix=new ut,this.projectionViewMatrix=new ut,this.worldPosition=new q,this.type=z||g?"orthographic":"perspective",this.type==="orthographic"?this.orthographic():this.perspective()}perspective({near:t=this.near,far:r=this.far,fov:o=this.fov,aspect:e=this.aspect}={}){return Object.assign(this,{near:t,far:r,fov:o,aspect:e}),this.projectionMatrix.fromPerspective({fov:o*(Math.PI/180),aspect:e,near:t,far:r}),this.type="perspective",this}orthographic({near:t=this.near,far:r=this.far,left:o=this.left||-1,right:e=this.right||1,bottom:y=this.bottom||-1,top:z=this.top||1,zoom:g=this.zoom}={}){return Object.assign(this,{near:t,far:r,left:o,right:e,bottom:y,top:z,zoom:g}),o/=g,e/=g,y/=g,z/=g,this.projectionMatrix.fromOrthogonal({left:o,right:e,bottom:y,top:z,near:t,far:r}),this.type="orthographic",this}updateMatrixWorld(){return super.updateMatrixWorld(),this.viewMatrix.inverse(this.worldMatrix),this.worldMatrix.getTranslation(this.worldPosition),this.projectionViewMatrix.multiply(this.projectionMatrix,this.viewMatrix),this}updateProjectionMatrix(){return this.type==="perspective"?this.perspective():this.orthographic()}lookAt(t){return super.lookAt(t,!0),this}project(t){return t.applyMatrix4(this.viewMatrix),t.applyMatrix4(this.projectionMatrix),this}unproject(t){return t.applyMatrix4(ie.inverse(this.projectionMatrix)),t.applyMatrix4(this.worldMatrix),this}updateFrustum(){this.frustum||(this.frustum=[new q,new q,new q,new q,new q,new q]);const t=this.projectionViewMatrix;this.frustum[0].set(t[3]-t[0],t[7]-t[4],t[11]-t[8]).constant=t[15]-t[12],this.frustum[1].set(t[3]+t[0],t[7]+t[4],t[11]+t[8]).constant=t[15]+t[12],this.frustum[2].set(t[3]+t[1],t[7]+t[5],t[11]+t[9]).constant=t[15]+t[13],this.frustum[3].set(t[3]-t[1],t[7]-t[5],t[11]-t[9]).constant=t[15]-t[13],this.frustum[4].set(t[3]-t[2],t[7]-t[6],t[11]-t[10]).constant=t[15]-t[14],this.frustum[5].set(t[3]+t[2],t[7]+t[6],t[11]+t[10]).constant=t[15]+t[14];for(let r=0;r<6;r++){const o=1/this.frustum[r].distance();this.frustum[r].multiply(o),this.frustum[r].constant*=o}}frustumIntersectsMesh(t,r=t.worldMatrix){if(!t.geometry.attributes.position||((!t.geometry.bounds||t.geometry.bounds.radius===1/0)&&t.geometry.computeBoundingSphere(),!t.geometry.bounds))return!0;const o=re;o.copy(t.geometry.bounds.center),o.applyMatrix4(r);const e=t.geometry.bounds.radius*r.getMaxScaleOnAxis();return this.frustumIntersectsSphere(o,e)}frustumIntersectsSphere(t,r){const o=ce;for(let e=0;e<6;e++){const y=this.frustum[e];if(o.copy(y).dot(t)+y.constant<-r)return!1}return!0}}class H extends Y{constructor(t,{width:r=1,height:o=1,widthSegments:e=1,heightSegments:y=1,attributes:z={}}={}){const g=e,d=y,n=(g+1)*(d+1),l=g*d*6,s=new Float32Array(n*3),h=new Float32Array(n*3),m=new Float32Array(n*2),u=l>65536?new Uint32Array(l):new Uint16Array(l);H.buildPlane(s,h,m,u,r,o,0,g,d),Object.assign(z,{position:{size:3,data:s},normal:{size:3,data:h},uv:{size:2,data:m},index:{data:u}}),super(t,z)}static buildPlane(t,r,o,e,y,z,g,d,n,l=0,s=1,h=2,m=1,u=-1,p=0,x=0){const P=p,M=y/d,v=z/n;for(let S=0;S<=n;S++){let R=S*v-z/2;for(let f=0;f<=d;f++,p++){let B=f*M-y/2;if(t[p*3+l]=B*m,t[p*3+s]=R*u,t[p*3+h]=g/2,r[p*3+l]=0,r[p*3+s]=0,r[p*3+h]=g>=0?1:-1,o[p*2]=f/d,o[p*2+1]=1-S/n,S===n||f===d)continue;let V=P+f+S*(d+1),W=P+f+(S+1)*(d+1),G=P+f+(S+1)*(d+1)+1,A=P+f+S*(d+1)+1;e[x*6]=V,e[x*6+1]=W,e[x*6+2]=A,e[x*6+3]=W,e[x*6+4]=G,e[x*6+5]=A,x++}}}}class at extends Y{constructor(t,{width:r=1,height:o=1,depth:e=1,widthSegments:y=1,heightSegments:z=1,depthSegments:g=1,attributes:d={}}={}){const n=y,l=z,s=g,h=(n+1)*(l+1)*2+(n+1)*(s+1)*2+(l+1)*(s+1)*2,m=(n*l*2+n*s*2+l*s*2)*6,u=new Float32Array(h*3),p=new Float32Array(h*3),x=new Float32Array(h*2),P=h>65536?new Uint32Array(m):new Uint16Array(m);let M=0,v=0;H.buildPlane(u,p,x,P,e,o,r,s,l,2,1,0,-1,-1,M,v),M+=(s+1)*(l+1),v+=s*l,H.buildPlane(u,p,x,P,e,o,-r,s,l,2,1,0,1,-1,M,v),M+=(s+1)*(l+1),v+=s*l,H.buildPlane(u,p,x,P,r,e,o,s,n,0,2,1,1,1,M,v),M+=(n+1)*(s+1),v+=n*s,H.buildPlane(u,p,x,P,r,e,-o,s,n,0,2,1,1,-1,M,v),M+=(n+1)*(s+1),v+=n*s,H.buildPlane(u,p,x,P,r,o,-e,n,l,0,1,2,-1,-1,M,v),M+=(n+1)*(l+1),v+=n*l,H.buildPlane(u,p,x,P,r,o,e,n,l,0,1,2,1,-1,M,v),Object.assign(d,{position:{size:3,data:u},normal:{size:3,data:p},uv:{size:2,data:x},index:{data:P}}),super(t,d)}}class et extends Y{constructor(t,{radius:r=.5,widthSegments:o=16,heightSegments:e=Math.ceil(o*.5),phiStart:y=0,phiLength:z=Math.PI*2,thetaStart:g=0,thetaLength:d=Math.PI,attributes:n={}}={}){const l=o,s=e,h=y,m=z,u=g,p=d,x=(l+1)*(s+1),P=l*s*6,M=new Float32Array(x*3),v=new Float32Array(x*3),S=new Float32Array(x*2),R=x>65536?new Uint32Array(P):new Uint16Array(P);let f=0,B=0,V=0,W=u+p;const G=[];let A=new q;for(let w=0;w<=s;w++){let C=[],E=w/s;for(let L=0;L<=l;L++,f++){let j=L/l,k=-r*Math.cos(h+j*m)*Math.sin(u+E*p),U=r*Math.cos(u+E*p),N=r*Math.sin(h+j*m)*Math.sin(u+E*p);M[f*3]=k,M[f*3+1]=U,M[f*3+2]=N,A.set(k,U,N).normalize(),v[f*3]=A.x,v[f*3+1]=A.y,v[f*3+2]=A.z,S[f*2]=j,S[f*2+1]=1-E,C.push(B++)}G.push(C)}for(let w=0;w<s;w++)for(let C=0;C<l;C++){let E=G[w][C+1],L=G[w][C],j=G[w+1][C],k=G[w+1][C+1];(w!==0||u>0)&&(R[V*3]=E,R[V*3+1]=L,R[V*3+2]=k,V++),(w!==s-1||W<Math.PI)&&(R[V*3]=L,R[V*3+1]=j,R[V*3+2]=k,V++)}Object.assign(n,{position:{size:3,data:M},normal:{size:3,data:v},uv:{size:2,data:S},index:{data:R}}),super(t,n)}}class X extends Y{constructor(t,{radiusTop:r=.5,radiusBottom:o=.5,height:e=1,radialSegments:y=8,heightSegments:z=1,openEnded:g=!1,thetaStart:d=0,thetaLength:n=Math.PI*2,attributes:l={}}={}){const s=y,h=z,m=d,u=n,p=g?0:o&&r?2:1,x=(s+1)*(h+1+p)+p,P=s*h*6+p*s*3,M=new Float32Array(x*3),v=new Float32Array(x*3),S=new Float32Array(x*2),R=x>65536?new Uint32Array(P):new Uint16Array(P);let f=0,B=0;const V=[];W(),g||(r&&G(!0),o&&G(!1));function W(){let A,w;const C=new q,E=(o-r)/e;for(w=0;w<=h;w++){const L=[],j=w/h,k=j*(o-r)+r;for(A=0;A<=s;A++){const U=A/s,N=U*u+m,rt=Math.sin(N),J=Math.cos(N);M.set([k*rt,(.5-j)*e,k*J],f*3),C.set(rt,E,J).normalize(),v.set([C.x,C.y,C.z],f*3),S.set([U,1-j],f*2),L.push(f++)}V.push(L)}for(A=0;A<s;A++)for(w=0;w<h;w++){const L=V[w][A],j=V[w+1][A],k=V[w+1][A+1],U=V[w][A+1];R.set([L,j,U,j,k,U],B*3),B+=2}}function G(A){let w;const C=A===!0?r:o,E=A===!0?1:-1,L=f;for(M.set([0,.5*e*E,0],f*3),v.set([0,E,0],f*3),S.set([.5,.5],f*2),f++,w=0;w<=s;w++){const k=w/s*u+m,U=Math.cos(k),N=Math.sin(k);M.set([C*N,.5*e*E,C*U],f*3),v.set([0,E,0],f*3),S.set([U*.5+.5,N*.5*E+.5],f*2),f++}for(w=0;w<s;w++){const j=L+w+1;A?R.set([j,j+1,L],B*3):R.set([j+1,j,L],B*3),B++}}Object.assign(l,{position:{size:3,data:M},normal:{size:3,data:v},uv:{size:2,data:S},index:{data:R}}),super(t,l)}}const me=`
    attribute vec3 position;
    attribute vec3 normal;
    attribute vec2 uv;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform mat3 normalMatrix;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    varying vec2 vUv;
    void main() {
        vec4 mv = modelViewMatrix * vec4(position, 1.0);
        vN = normalize(normalMatrix * normal);
        vV = normalize(-mv.xyz);
        vObj = position;
        vUv = uv;
        gl_Position = projectionMatrix * mv;
    }
`,Dt=`
    float hash3(vec3 p) { return fract(sin(dot(p, vec3(127.1, 311.7, 74.7))) * 43758.5453); }
    vec3 hash33(vec3 p) {
        return fract(sin(vec3(dot(p, vec3(127.1, 311.7, 74.7)), dot(p, vec3(269.5, 183.3, 246.1)), dot(p, vec3(113.5, 271.9, 124.6)))) * 43758.5453);
    }
    float noise3(vec3 p) {
        vec3 i = floor(p);
        vec3 f = fract(p);
        f = f * f * (3.0 - 2.0 * f);
        return mix(
            mix(mix(hash3(i), hash3(i + vec3(1.0, 0.0, 0.0)), f.x), mix(hash3(i + vec3(0.0, 1.0, 0.0)), hash3(i + vec3(1.0, 1.0, 0.0)), f.x), f.y),
            mix(mix(hash3(i + vec3(0.0, 0.0, 1.0)), hash3(i + vec3(1.0, 0.0, 1.0)), f.x), mix(hash3(i + vec3(0.0, 1.0, 1.0)), hash3(i + vec3(1.0, 1.0, 1.0)), f.x), f.y),
            f.z
        );
    }
    float fbm(vec3 p) {
        float a = 0.5;
        float s = 0.0;
        for (int i = 0; i < 4; i++) {
            s += a * noise3(p);
            p *= 2.03;
            a *= 0.5;
        }
        return s;
    }
`,it=`
    precision highp float;
    uniform float uTime;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    varying vec2 vUv;
    const vec3 L = vec3(-0.55, 0.75, 0.65);
`,he=`
    ${it}
    uniform vec3 uColor;
    uniform vec3 uColor2;
    uniform vec3 uShade;
    uniform vec3 uRim;
    uniform float uMode;
    uniform float uAmbient;
    uniform float uSpec;
    void main() {
        vec3 N = normalize(vN);
        if (!gl_FrontFacing) N = -N;
        vec3 Ld = normalize(L);
        vec3 V = normalize(vV);
        float d = dot(N, Ld) * 0.5 + 0.5;
        d = d * d;
        vec3 base = uColor;
        if (uMode > 1.5 && uMode < 2.5) {
            float a = atan(vObj.x, vObj.z) / 6.2831853 + 0.5;
            float g = a * 12.0;
            base = mod(floor(g), 2.0) < 0.5 ? uColor : uColor2;
            float f = fract(g);
            float seam = 1.0 - smoothstep(0.0, 0.05, min(f, 1.0 - f));
            base *= 1.0 - 0.22 * seam;
            base *= 0.95 + 0.12 * smoothstep(-1.0, 1.0, vObj.y);
            float band = step(-0.14, vObj.y) * step(vObj.y, 0.06);
            base = mix(base, vec3(0.98, 0.86, 0.42), band * 0.9);
            base = mix(base, uColor * 0.85, smoothstep(0.82, 0.95, vObj.y));
        }
        vec3 lit = mix(uShade, base * vec3(1.06, 1.02, 0.92), d);
        lit = mix(lit, base, uAmbient);
        float rim = pow(1.0 - max(dot(N, V), 0.0), 3.0);
        lit += uRim * rim;
        lit += vec3(1.0, 0.97, 0.88) * pow(max(dot(reflect(-Ld, N), V), 0.0), 28.0) * uSpec;
        lit += uShade * 0.25 * pow(1.0 - max(dot(N, V), 0.0), 2.0);
        if (uMode > 2.5) lit = base + uRim * rim;
        gl_FragColor = vec4(lit, 1.0);
    }
`,bt=`
    uniform vec3 uRingN;
    uniform mat3 uRingM;
    const vec3 LO = vec3(-0.55, 0.75, 0.65);
    float ringDensity(float u) {
        float rings = 0.5 + 0.5 * sin(u * 70.0) * sin(u * 23.0 + 1.0);
        float gap = smoothstep(0.0, 0.03, abs(u - 0.58));
        float fine = 0.5 + 0.5 * sin(u * 260.0);
        return smoothstep(0.0, 0.06, u) * smoothstep(1.0, 0.9, u) * (0.25 + 0.6 * rings) * (0.8 + 0.2 * fine) * gap;
    }
`,ue=`
    ${it}
    ${Dt}
    ${bt}
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj);
        float sp = uTime * 0.1;
        p = vec3(p.x * cos(sp) - p.z * sin(sp), p.y, p.x * sin(sp) + p.z * cos(sp));
        vec3 q = p + 0.22 * vec3(fbm(p * 3.0 + uTime * 0.01), fbm(p * 3.0 + 7.0), fbm(p * 3.0 + 13.0));
        float warp = fbm(q * 2.4 + 3.0);
        float bands = sin((q.y + warp * 0.26) * 30.0 + fbm(q * 6.0) * 2.5) * 0.5 + 0.5;
        float broad = sin((q.y + warp * 0.4) * 7.0) * 0.5 + 0.5;
        float fine = fbm(q * vec3(2.5, 26.0, 2.5));
        float vein = smoothstep(0.42, 0.5, abs(fbm(q * vec3(6.0, 40.0, 6.0)) - 0.5) + 0.4) ;
        float storm = smoothstep(0.1, 0.0, length((p - normalize(vec3(0.6, -0.28, 0.75))) * vec3(1.0, 2.4, 1.0)));
        vec3 deep = vec3(0.03, 0.13, 0.09);
        vec3 mid = vec3(0.13, 0.36, 0.17);
        vec3 hi = vec3(0.5, 0.74, 0.3);
        vec3 cream = vec3(0.82, 0.88, 0.62);
        vec3 c = mix(deep, mid, broad * 0.8 + bands * 0.2);
        c = mix(c, hi, smoothstep(0.45, 0.95, fine) * (0.25 + 0.5 * broad));
        c = mix(c, cream, smoothstep(0.78, 1.0, bands * fine * 1.6) * 0.35);
        c = mix(c, vec3(0.92, 0.82, 0.48), storm * 0.75);
        c *= 0.85 + 0.3 * fine;
        c = mix(c, c * 0.65, (1.0 - vein) * 0.35);
        float nl = dot(N, normalize(L));
        float lit = smoothstep(-0.12, 0.55, nl);
        // ring shadow cast on the globe
        vec3 P = normalize(vObj) * 1.25;
        float dn = dot(LO, uRingN);
        float shadow = 0.0;
        if (abs(dn) > 0.001) {
            float t = -dot(P, uRingN) / dn;
            if (t > 0.0) {
                float rr = length(P + LO * t);
                shadow = ringDensity((rr - 1.65) / 1.05);
            }
        }
        lit *= 1.0 - shadow * 0.85;
        vec3 warm = vec3(1.05, 1.0, 0.88);
        vec3 col = c * (0.05 + 1.05 * lit) * warm;
        col += c * vec3(0.0, 0.12, 0.08) * (1.0 - lit) * 0.6;
        float spec = pow(max(dot(reflect(-normalize(L), N), V), 0.0), 18.0) * 0.18 * lit;
        float fres = pow(1.0 - max(dot(N, V), 0.0), 2.6);
        col += vec3(0.5, 0.95, 0.3) * fres * (0.15 + 1.0 * smoothstep(-0.4, 0.6, nl)) + spec;
        gl_FragColor = vec4(col, 1.0);
    }
`,pe=`
    ${it}
    ${Dt}
    ${bt}
    float craters(vec3 p) {
        vec3 b = floor(p);
        float m = 1.0;
        for (int x = 0; x <= 1; x++) {
            for (int y = 0; y <= 1; y++) {
                for (int z = 0; z <= 1; z++) {
                    vec3 c = b + vec3(float(x), float(y), float(z));
                    vec3 feat = c + (hash33(c) - 0.5) * 0.6;
                    m = min(m, length(p - feat));
                }
            }
        }
        return m;
    }
    float height(vec3 p) {
        float cr = craters(p);
        float bowl = smoothstep(0.4, 0.15, cr);
        float rim = smoothstep(0.46, 0.4, cr) - smoothstep(0.4, 0.33, cr);
        return -bowl * 0.55 + rim * 0.4 + 0.12 * fbm(p * 2.5);
    }
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj) * 4.0;
        float h0 = height(p);
        float h1 = height(p + normalize(LO) * 0.14);
        float bump = (h1 - h0) / 0.14;
        float maria = smoothstep(0.45, 0.6, fbm(p * 0.7 + 2.0));
        float tone = 0.78 - 0.2 * maria + 0.08 * fbm(p * 5.0) + 0.1 * h0;
        float lit = smoothstep(-0.15, 0.7, dot(N, normalize(L)));
        lit *= 1.0 - clamp(bump * 0.55, -0.4, 0.75);
        vec3 col = vec3(tone) * vec3(0.96, 0.97, 1.0) * (0.08 + 1.05 * lit);
        col += vec3(0.2, 0.4, 0.28) * pow(1.0 - max(dot(N, V), 0.0), 3.0) * 0.5;
        gl_FragColor = vec4(col, 1.0);
    }
`,de=`
    attribute vec3 position;
    attribute vec3 normal;
    attribute vec3 offset;
    attribute float rscale;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform mat3 normalMatrix;
    varying vec3 vN;
    varying float vH;
    void main() {
        float h = fract(sin(dot(offset, vec3(12.9898, 78.233, 37.719))) * 43758.5453);
        vec3 pos = position * vec3(1.0 + 0.6 * h, 1.0, 1.0 - 0.35 * h) * rscale + offset;
        vN = normalize(normalMatrix * normal);
        vH = h;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
    }
`,ve=`
    precision highp float;
    varying vec3 vN;
    varying float vH;
    void main() {
        float d = dot(normalize(vN), normalize(vec3(-0.55, 0.75, 0.65))) * 0.5 + 0.5;
        vec3 base = mix(vec3(0.34, 0.38, 0.28), vec3(0.74, 0.8, 0.52), vH);
        gl_FragColor = vec4(base * (0.16 + d * d * 1.15), 1.0);
    }
`,fe=`
    attribute vec3 position;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform float uTime;
    varying float vA;
    void main() {
        float h = fract(sin(dot(position, vec3(12.9898, 78.233, 37.719))) * 43758.5453);
        vA = 0.45 + 0.55 * sin(uTime * (0.8 + h * 2.0) + h * 40.0);
        gl_PointSize = (2.0 + h * 3.5) * (0.6 + 0.5 * vA);
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`,ge=`
    precision highp float;
    varying float vA;
    void main() {
        float r = length(gl_PointCoord - 0.5) * 2.0;
        float a = pow(clamp(1.0 - r, 0.0, 1.0), 1.6) * (0.35 + 0.65 * vA);
        gl_FragColor = vec4(vec3(0.85, 1.0, 0.72) * a, a);
    }
`,we=`
    ${it}
    ${bt}
    void main() {
        float u = vUv.x;
        float d = ringDensity(u);
        vec3 Pp = uRingM * vObj;
        vec3 Ln = normalize(LO);
        float s = length(cross(Pp, Ln));
        float behind = step(dot(Pp, Ln), 0.0);
        float shadow = behind * (1.0 - smoothstep(1.12, 1.3, s));
        float rings = 0.5 + 0.5 * sin(u * 70.0) * sin(u * 23.0 + 1.0);
        vec3 col = mix(vec3(0.42, 0.68, 0.22), vec3(0.95, 0.98, 0.76), rings);
        col *= 1.0 - shadow * 0.88;
        float a = d * (1.0 - shadow * 0.35);
        gl_FragColor = vec4(col * a, a);
    }
`,xe=`
    ${it}
    void main() {
        vec3 N = normalize(vN);
        if (!gl_FrontFacing) N = -N;
        vec2 g = abs(fract(vUv * vec2(6.0, 3.0)) - 0.5);
        float line = smoothstep(0.46, 0.5, max(g.x, g.y));
        vec3 cell = mix(vec3(0.1, 0.22, 0.5), vec3(0.2, 0.45, 0.8), vUv.y);
        vec3 col = mix(cell, vec3(0.7, 0.95, 0.4), line * 0.7);
        float d = dot(N, normalize(L)) * 0.5 + 0.5;
        col *= 0.45 + 0.7 * d;
        col += pow(max(dot(reflect(-normalize(L), N), normalize(vV)), 0.0), 20.0) * 0.5;
        gl_FragColor = vec4(col, 1.0);
    }
`,Ht=`
    attribute vec3 position;
    attribute vec2 uv;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    varying vec2 vUv;
    void main() {
        vUv = uv;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`,Wt=`
    precision highp float;
    uniform vec3 uColor;
    uniform float uTime;
    uniform float uRays;
    varying vec2 vUv;
    void main() {
        vec2 p = vUv - 0.5;
        float r = length(p) * 2.0;
        float a = pow(clamp(1.0 - r, 0.0, 1.0), 2.2) * 0.85;
        if (uRays > 0.5) {
            float ang = atan(p.y, p.x);
            float ray = pow(abs(sin(ang * 8.0 + uTime * 0.18)), 10.0);
            a = ray * smoothstep(1.0, 0.15, r) * 0.55 + a * 0.4;
        }
        gl_FragColor = vec4(uColor * a, a);
    }
`;function ye(T,t,r){const o=[];for(let n=0;n<t.length-1;n++){const l=t[Math.max(n-1,0)],s=t[n],h=t[n+1],m=t[Math.min(n+2,t.length-1)];for(let u=0;u<6;u++){const p=u/6,x=p*p,P=x*p;o.push([.5*(2*s[0]+(-l[0]+h[0])*p+(2*l[0]-5*s[0]+4*h[0]-m[0])*x+(-l[0]+3*s[0]-3*h[0]+m[0])*P),.5*(2*s[1]+(-l[1]+h[1])*p+(2*l[1]-5*s[1]+4*h[1]-m[1])*x+(-l[1]+3*s[1]-3*h[1]+m[1])*P)])}}o.push(t[t.length-1]);const e=[],y=[],z=[],g=[];for(let n=0;n<o.length;n++){const l=o[Math.max(n-1,0)],s=o[Math.min(n+1,o.length-1)],h=s[0]-l[0],m=s[1]-l[1],u=Math.hypot(h,m)||1,p=m/u,x=-h/u;for(let P=0;P<=r;P++){const M=P/r*Math.PI*2,v=Math.cos(M),S=Math.sin(M);e.push(o[n][0]*S,o[n][1],o[n][0]*v),y.push(p*S,x,p*v),z.push(P/r,n/(o.length-1))}}const d=r+1;for(let n=0;n<o.length-1;n++)for(let l=0;l<r;l++){const s=n*d+l,h=s+1,m=s+d,u=m+1;g.push(s,m,h,h,m,u)}return new Y(T,{position:{size:3,data:new Float32Array(e)},normal:{size:3,data:new Float32Array(y)},uv:{size:2,data:new Float32Array(z)},index:{data:new Uint16Array(g)}})}function Me(T,t,r,o){const e=[],y=[],z=[],g=[];for(let d=0;d<=o;d++){const n=d/o*Math.PI*2,l=Math.cos(n),s=Math.sin(n);if(e.push(l*t,0,s*t,l*r,0,s*r),y.push(0,1,0,0,1,0),z.push(0,d/o,1,d/o),d<o){const h=d*2;g.push(h,h+1,h+2,h+1,h+3,h+2)}}return new Y(T,{position:{size:3,data:new Float32Array(e)},normal:{size:3,data:new Float32Array(y)},uv:{size:2,data:new Float32Array(z)},index:{data:new Uint16Array(g)}})}function Ae(T){const t=window.innerWidth<768,r=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;let o;try{o=new ae({canvas:T,alpha:!0,antialias:!t,premultipliedAlpha:!0,dpr:Math.min(window.devicePixelRatio||1,t?1:1.5)})}catch{return()=>{}}const e=o.gl;e.clearColor(0,0,0,0);const y=new le(e,{fov:35});y.position.set(0,.2,10),y.lookAt([0,0,0]);const z=new I,g=new I;g.setParent(z);const d=new I,n=new I;d.setParent(g),n.setParent(g);const l=[];let s=null;const h=(a,i={},b=me)=>{const c={uTime:{value:0},uColor:{value:i.color||[1,1,1]},uColor2:{value:i.color2||i.color||[1,1,1]},uShade:{value:i.shade||[.05,.06,.1]},uRim:{value:i.rim||[0,0,0]},uMode:{value:i.mode||0},uAmbient:{value:i.ambient??0},uSpec:{value:i.spec??0},uRays:{value:i.rays?1:0},uRingN:{value:[0,1,0]},uRingM:{value:[1,0,0,0,1,0,0,0,1]}};return i.ring&&(s=c),l.push(c.uTime),new Mt(e,{vertex:b,fragment:a,cullFace:i.twoSided||i.transparent?null:e.BACK,transparent:!!i.transparent,depthWrite:!i.transparent,uniforms:c})},m=(a,i,b)=>{const c=new ht(e,{geometry:a,program:i});return c.setParent(b),c},u=a=>h(he,a),p=new I;p.setParent(d);const x=h(ue,{ring:!0}),P=s;m(new et(e,{radius:1.25,widthSegments:64,heightSegments:48}),x,p);const M=m(Me(e,1.65,2.7,128),h(we,{transparent:!0,ring:!0}),p);M.rotation.x=.28,M.rotation.z=-.32,M.updateMatrix();const v=M.matrix,S=[v[0],v[1],v[2],v[4],v[5],v[6],v[8],v[9],v[10]],R=[v[4],v[5],v[6]];P.uRingN.value=R,s.uRingM.value=S;const f=new I;f.setParent(p),f.rotation.x=.28,f.rotation.z=-.32;const B=new et(e,{radius:1,widthSegments:7,heightSegments:5}),V=110,W=new Float32Array(V*3),G=new Float32Array(V);for(let a=0;a<V;a++){let i=1.75+Math.random()*.9;Math.abs((i-1.65)/1.05-.58)<.04&&(i+=.1);const b=Math.random()*Math.PI*2;W.set([Math.cos(b)*i,(Math.random()-.5)*.05,Math.sin(b)*i],a*3),G[a]=.014+Math.random()*Math.random()*.05}B.addAttribute("offset",{size:3,data:W,instanced:1}),B.addAttribute("rscale",{size:1,data:G,instanced:1}),m(B,new Mt(e,{vertex:de,fragment:ve}),f);const A=70,w=new Float32Array(A*3);for(let a=0;a<A;a++)w.set([(Math.random()-.5)*7.2,(Math.random()-.5)*5.4,-1.5-Math.random()*2],a*3);const C={uTime:{value:0}};l.push(C.uTime),new ht(e,{mode:e.POINTS,geometry:new Y(e,{position:{size:3,data:w}}),program:new Mt(e,{vertex:fe,fragment:ge,transparent:!0,depthWrite:!1,uniforms:C})}).setParent(d);const L=new ht(e,{geometry:new H(e,{width:1,height:1}),program:h(Wt,{color:[.45,.85,.2],transparent:!0},Ht)});L.scale.set(5.4,5.4,1),L.setParent(p),L.position.z=-1.6;const j=new I;j.setParent(d),m(new et(e,{radius:.3,widthSegments:40,heightSegments:28}),h(pe),j).position.set(2.8,.85,0);const U=new I;U.setParent(d),U.rotation.z=.45;const N=new I;N.setParent(U),N.position.set(0,0,2.6),N.scale.set(1,1,1);const rt=u({color:[.92,.76,.3],shade:[.25,.14,.04],spec:.8,rim:[.2,.15,.05]}),J=u({color:[.86,.88,.92],shade:[.1,.12,.18],spec:.7,rim:[.1,.14,.22]}),Kt=m(new X(e,{radiusTop:.2,radiusBottom:.2,height:.36,radialSegments:8}),rt,N);Kt.rotation.z=Math.PI/2;const Xt=m(new X(e,{radiusTop:.025,radiusBottom:.025,height:1.3,radialSegments:6}),J,N);Xt.rotation.z=Math.PI/2;const Yt=h(xe,{twoSided:!0});[-1,1].forEach(a=>{[.62,1.26].forEach(i=>{const b=m(new H(e,{width:.6,height:.34}),Yt,N);b.position.set(a*i,0,0),b.rotation.x=.15})}),m(new X(e,{radiusTop:.16,radiusBottom:.02,height:.1,radialSegments:16}),J,N).position.set(0,.36,0),m(new X(e,{radiusTop:.012,radiusBottom:.012,height:.2,radialSegments:5}),J,N).position.set(0,.24,0);const pt=u({color:[.78,.8,.86],shade:[.1,.12,.18],spec:.6});[-1,1].forEach(a=>{[[.17],[-.17]].forEach(([c])=>{m(new at(e,{width:1.28,height:.02,depth:.025}),pt,N).position.set(a*.94,c,0)}),m(new at(e,{width:.02,height:.36,depth:.025}),pt,N).position.set(a*.94,0,0),m(new at(e,{width:.02,height:.36,depth:.025}),pt,N).position.set(a*1.58,0,0)}),[[.09,-.2],[-.09,-.2]].forEach(([a,i])=>{const b=m(new X(e,{radiusTop:.025,radiusBottom:.045,height:.08,radialSegments:10}),J,N);b.position.set(a,i-.03,.14),b.rotation.x=Math.PI/2});const zt=m(new X(e,{radiusTop:.09,radiusBottom:.015,height:.06,radialSegments:14}),J,N);zt.position.set(-.12,-.24,-.12),zt.rotation.x=Math.PI/2+.6;const Pt=m(new et(e,{radius:.03,widthSegments:10,heightSegments:8}),u({color:[.7,1,.3],mode:3,rim:[.2,.4,.1]}),N);Pt.position.set(0,.36,0);const ct=new I;ct.setParent(n),ct.position.set(2.5,1.5,-2.8),m(new et(e,{radius:.8,widthSegments:36,heightSegments:24}),u({color:[1,.9,.45],rim:[.25,.12,0],mode:3}),ct);const dt=new ht(e,{geometry:new H(e,{width:1,height:1}),program:h(Wt,{color:[1,.85,.3],transparent:!0,rays:!0},Ht)});dt.scale.set(6.2,6.2,1),dt.setParent(ct),dt.position.z=-.2;const Jt=u({color:[1,1,1],shade:[.66,.77,.93],ambient:.2,rim:[.12,.12,.1]}),Qt=new et(e,{radius:1,widthSegments:24,heightSegments:16}),At=[],Zt=[[0,0,0,.62],[.72,-.1,.05,.52],[-.72,-.1,0,.5],[.28,.34,0,.52],[-.3,.28,.1,.44],[1.24,-.2,0,.36],[-1.2,-.22,0,.34],[.5,.05,.3,.42],[-.1,-.05,.38,.4],[.9,.18,.12,.3],[-.85,.16,.1,.3],[0,.52,-.05,.3],[.62,-.26,.28,.3],[-.55,-.24,.3,.3],[1.5,-.28,0,.22],[-1.5,-.3,0,.2]],vt=(a,i,b,c,F)=>{const O=new I;O.setParent(n),O.position.set(a,i,b),O.scale.set(c,c,c),Zt.forEach(([$,_,Z,K])=>{const tt=m(Qt,Jt,O);tt.position.set($,_,Z),tt.scale.set(K*1.2,K*.95,K)}),At.push({node:O,speed:F,base:c})};vt(-2.4,1.9,-1.6,.95,.1),vt(2.2,-1.9,-1.2,1.1,.07),vt(-1.6,-.9,-.6,.7,.13);const te=ye(e,[[.26,-1.08],[.36,-.92],[.66,-.68],[.9,-.32],[.98,.1],[.86,.55],[.55,.88],[.2,1.08],[0,1.12]],48),ft=u({color:[.56,.37,.2],shade:[.2,.12,.06]}),ee=u({color:[1,.62,.15],rim:[.3,.1,0],mode:3}),Ft=[],St=(a,i,b)=>{const c=new I;c.setParent(n),c.scale.set(a,a,a),m(te,u({color:i,color2:b,shade:[.28,.36,.2],mode:2,ambient:.12,spec:.35,rim:[.1,.1,.06]}),c);const F=m(new at(e,{width:.36,height:.24,depth:.36}),ft,c);F.position.y=-1.62;const O=m(new at(e,{width:.42,height:.05,depth:.42}),ft,c);O.position.y=-1.5,[[-1,-1],[1,-1],[-1,1],[1,1]].forEach(([Z,K])=>{const tt=m(new X(e,{radiusTop:.012,radiusBottom:.012,height:.62,radialSegments:4}),ft,c);tt.position.set(Z*.14,-1.2,K*.14),tt.rotation.z=Z*-.16,tt.rotation.x=K*.16});const $=m(new X(e,{radiusTop:0,radiusBottom:.07,height:.26,radialSegments:10}),ee,c);$.position.y=-1.18,Ft.push($);const _=m(new X(e,{radiusTop:.27,radiusBottom:.15,height:.22,radialSegments:20}),u({color:[.95,.85,.55],shade:[.4,.3,.15],spec:.2}),c);return _.position.y=-1,c},lt=St(.72,[.45,.72,.1],[1,.97,.9]);lt.position.set(.5,.2,.6);const jt=St(.36,[.98,.55,.18],[1,.97,.9]);jt.position.set(-1.9,.9,-1.4);const Nt=new Y(e,{position:{size:3,data:new Float32Array([0,0,0,.3,.05,.05,.1,0,-.12])},normal:{size:3,data:new Float32Array([0,1,0,0,1,0,0,1,0])},uv:{size:2,data:new Float32Array([0,0,1,0,0,1])}}),Ot=u({color:[.2,.26,.36],shade:[.1,.14,.22],ambient:.6,twoSided:!0}),Vt=[];[[1.55,-1.5,.11,.2,.28],[1.25,-1.9,.09,.55,.2],[-1.45,-2,.1,.8,.14]].forEach(([a,i,b,c,F])=>{const O=new I;O.setParent(n);const $=new I;$.setParent(O);const _=new I;_.setParent(O);const Z=m(Nt,Ot,$),K=m(Nt,Ot,_);K.scale.x=-1,Z.scale.set(2.4),K.scale.set(-2.4,2.4,2.4),Vt.push({node:O,l:$,r:_,y:a,z:i,size:b*3.4,phase:c,speed:F})});const D={nose:[0,0,.7],l:[-.55,.04,-.4],r:[.55,.04,-.4],keel:[0,-.16,-.4],tail:[0,.02,-.4]},oe=[[D.nose,D.l,D.tail],[D.nose,D.tail,D.r],[D.nose,D.keel,D.tail]],gt=[],Ct=[];oe.forEach(([a,i,b])=>{const c=[i[0]-a[0],i[1]-a[1],i[2]-a[2]],F=[b[0]-a[0],b[1]-a[1],b[2]-a[2]];let O=[c[1]*F[2]-c[2]*F[1],c[2]*F[0]-c[0]*F[2],c[0]*F[1]-c[1]*F[0]];const $=Math.hypot(...O)||1;O=O.map(_=>_/$),[a,i,b].forEach(_=>{gt.push(..._),Ct.push(...O)})});const ne=new Y(e,{position:{size:3,data:new Float32Array(gt)},normal:{size:3,data:new Float32Array(Ct)},uv:{size:2,data:new Float32Array(gt.length/3*2)}}),ot=new I;ot.setParent(n),m(ne,u({color:[1,1,1],shade:[.62,.7,.82],ambient:.1,twoSided:!0,rim:[.05,.08,.04]}),ot).scale.set(.95,.95,.95);let Lt=3.7,It=2.8,nt=0,st=0;function Rt(){if(!nt||!st)return;const a=Math.tan(35*Math.PI/360),i=Math.max(It/a,Lt/(nt/st*a));y.position.set(0,.2,i)}const Ut=()=>{const a=document.documentElement.getAttribute("data-theme")==="light";d.visible=!a,n.visible=a,Lt=a?3.6:3.7,It=2.8,Rt()},Tt=()=>{const a=T.parentElement?.getBoundingClientRect()||T.getBoundingClientRect();!a.width||!a.height||(nt=a.width,st=a.height,o.setSize(nt,st),y.perspective({aspect:nt/st}),Rt())};Tt(),Ut();let Q=null;const Et=new MutationObserver(()=>{Ut(),Q===null&&mt(performance.now())});Et.observe(document.documentElement,{attributes:!0,attributeFilter:["data-theme"]});const kt=new ResizeObserver(()=>{Tt(),Q===null&&mt(performance.now())});kt.observe(T.parentElement||T);let _t=0,Bt=0;const Gt=a=>{_t=(a.clientX/window.innerWidth-.5)*2,Bt=(a.clientY/window.innerHeight-.5)*2};!t&&!r&&window.addEventListener("pointermove",Gt,{passive:!0});let wt=!0;const se=performance.now();function mt(a){const i=(a-se)/1e3;l.forEach(c=>c.value=i),g.rotation.y+=(_t*.16-g.rotation.y)*.05,g.rotation.x+=(Bt*.08-g.rotation.x)*.05,j.rotation.y=i*.3,j.rotation.z=.12,U.rotation.y=-i*.5,f.rotation.y=i*.04,Pt.scale.set(.7+.6*Math.max(0,Math.sin(i*4))),d.position.y=Math.sin(i*.6)*.06,At.forEach(c=>{c.node.position.x+=c.speed*.016,c.node.position.x>3.6&&(c.node.position.x=-3.6);const F=c.base*Math.min(1,Math.max(0,(3.4-Math.abs(c.node.position.x))/.9));c.node.scale.set(F,F,F)}),lt.position.y=.2+Math.sin(i*.7)*.1,lt.rotation.y=i*.18,lt.rotation.z=Math.sin(i*.5)*.03,jt.position.y=.9+Math.sin(i*.55+1)*.08,Ft.forEach((c,F)=>c.scale.set(1+.15*Math.sin(i*18+F),1+.35*Math.sin(i*23+F*2),1+.15*Math.sin(i*17+F))),Vt.forEach((c,F)=>{const O=(i*c.speed+c.phase)%1;c.node.position.set(-3.5+O*7,c.y+Math.sin(i*1.3+F*2)*.12,c.z);const $=Math.min(1,Math.min(O,1-O)*8);c.node.scale.set(c.size*$);const _=Math.sin(i*9+F*1.7)*.6;c.l.rotation.z=_,c.r.rotation.z=-_});const b=i*.35;ot.position.set(Math.cos(b)*2.8,-1.1+Math.sin(b*2)*.3,Math.sin(b)*1.4+1),ot.rotation.y=-b+Math.PI,ot.rotation.z=Math.cos(b*2)*.2,o.render({scene:z,camera:y})}const $t=a=>{try{mt(a)}catch(i){console.error(i)}Q=requestAnimationFrame($t)},xt=()=>{Q===null&&!r&&wt&&!document.hidden&&(Q=requestAnimationFrame($t))},yt=()=>{Q!==null&&cancelAnimationFrame(Q),Q=null};mt(performance.now()),T.classList.add("is-ready");const qt=new IntersectionObserver(([a])=>{wt=a.isIntersecting,wt?xt():yt()});return qt.observe(T),document.addEventListener("visibilitychange",()=>document.hidden?yt():xt()),xt(),()=>{yt(),qt.disconnect(),kt.disconnect(),Et.disconnect(),window.removeEventListener("pointermove",Gt)}}export{Ae as mountScene};
