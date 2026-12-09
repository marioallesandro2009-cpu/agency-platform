import{T as k,a as ct,V as G,G as X,R as Wt,M as dt,P as Ht}from"./Mesh-uU8OXhrh.js";const Dt=new ct,qt=new G,Kt=new G;class Xt extends k{constructor(t,{near:i=.1,far:o=100,fov:e=45,aspect:x=1,left:b,right:w,bottom:m,top:n,zoom:a=1}={}){super(),Object.assign(this,{near:i,far:o,fov:e,aspect:x,left:b,right:w,bottom:m,top:n,zoom:a}),this.projectionMatrix=new ct,this.viewMatrix=new ct,this.projectionViewMatrix=new ct,this.worldPosition=new G,this.type=b||w?"orthographic":"perspective",this.type==="orthographic"?this.orthographic():this.perspective()}perspective({near:t=this.near,far:i=this.far,fov:o=this.fov,aspect:e=this.aspect}={}){return Object.assign(this,{near:t,far:i,fov:o,aspect:e}),this.projectionMatrix.fromPerspective({fov:o*(Math.PI/180),aspect:e,near:t,far:i}),this.type="perspective",this}orthographic({near:t=this.near,far:i=this.far,left:o=this.left||-1,right:e=this.right||1,bottom:x=this.bottom||-1,top:b=this.top||1,zoom:w=this.zoom}={}){return Object.assign(this,{near:t,far:i,left:o,right:e,bottom:x,top:b,zoom:w}),o/=w,e/=w,x/=w,b/=w,this.projectionMatrix.fromOrthogonal({left:o,right:e,bottom:x,top:b,near:t,far:i}),this.type="orthographic",this}updateMatrixWorld(){return super.updateMatrixWorld(),this.viewMatrix.inverse(this.worldMatrix),this.worldMatrix.getTranslation(this.worldPosition),this.projectionViewMatrix.multiply(this.projectionMatrix,this.viewMatrix),this}updateProjectionMatrix(){return this.type==="perspective"?this.perspective():this.orthographic()}lookAt(t){return super.lookAt(t,!0),this}project(t){return t.applyMatrix4(this.viewMatrix),t.applyMatrix4(this.projectionMatrix),this}unproject(t){return t.applyMatrix4(Dt.inverse(this.projectionMatrix)),t.applyMatrix4(this.worldMatrix),this}updateFrustum(){this.frustum||(this.frustum=[new G,new G,new G,new G,new G,new G]);const t=this.projectionViewMatrix;this.frustum[0].set(t[3]-t[0],t[7]-t[4],t[11]-t[8]).constant=t[15]-t[12],this.frustum[1].set(t[3]+t[0],t[7]+t[4],t[11]+t[8]).constant=t[15]+t[12],this.frustum[2].set(t[3]+t[1],t[7]+t[5],t[11]+t[9]).constant=t[15]+t[13],this.frustum[3].set(t[3]-t[1],t[7]-t[5],t[11]-t[9]).constant=t[15]-t[13],this.frustum[4].set(t[3]-t[2],t[7]-t[6],t[11]-t[10]).constant=t[15]-t[14],this.frustum[5].set(t[3]+t[2],t[7]+t[6],t[11]+t[10]).constant=t[15]+t[14];for(let i=0;i<6;i++){const o=1/this.frustum[i].distance();this.frustum[i].multiply(o),this.frustum[i].constant*=o}}frustumIntersectsMesh(t,i=t.worldMatrix){if(!t.geometry.attributes.position||((!t.geometry.bounds||t.geometry.bounds.radius===1/0)&&t.geometry.computeBoundingSphere(),!t.geometry.bounds))return!0;const o=qt;o.copy(t.geometry.bounds.center),o.applyMatrix4(i);const e=t.geometry.bounds.radius*i.getMaxScaleOnAxis();return this.frustumIntersectsSphere(o,e)}frustumIntersectsSphere(t,i){const o=Kt;for(let e=0;e<6;e++){const x=this.frustum[e];if(o.copy(x).dot(t)+x.constant<-i)return!1}return!0}}class W extends X{constructor(t,{width:i=1,height:o=1,widthSegments:e=1,heightSegments:x=1,attributes:b={}}={}){const w=e,m=x,n=(w+1)*(m+1),a=w*m*6,s=new Float32Array(n*3),r=new Float32Array(n*3),l=new Float32Array(n*2),h=a>65536?new Uint32Array(a):new Uint16Array(a);W.buildPlane(s,r,l,h,i,o,0,w,m),Object.assign(b,{position:{size:3,data:s},normal:{size:3,data:r},uv:{size:2,data:l},index:{data:h}}),super(t,b)}static buildPlane(t,i,o,e,x,b,w,m,n,a=0,s=1,r=2,l=1,h=-1,u=0,y=0){const z=u,M=x/m,p=b/n;for(let A=0;A<=n;A++){let V=A*p-b/2;for(let v=0;v<=m;v++,u++){let I=v*M-x/2;if(t[u*3+a]=I*l,t[u*3+s]=V*h,t[u*3+r]=w/2,i[u*3+a]=0,i[u*3+s]=0,i[u*3+r]=w>=0?1:-1,o[u*2]=v/m,o[u*2+1]=1-A/n,A===n||v===m)continue;let L=z+v+A*(m+1),$=z+v+(A+1)*(m+1),j=z+v+(A+1)*(m+1)+1,P=z+v+A*(m+1)+1;e[y*6]=L,e[y*6+1]=$,e[y*6+2]=P,e[y*6+3]=$,e[y*6+4]=j,e[y*6+5]=P,y++}}}}class Ct extends X{constructor(t,{width:i=1,height:o=1,depth:e=1,widthSegments:x=1,heightSegments:b=1,depthSegments:w=1,attributes:m={}}={}){const n=x,a=b,s=w,r=(n+1)*(a+1)*2+(n+1)*(s+1)*2+(a+1)*(s+1)*2,l=(n*a*2+n*s*2+a*s*2)*6,h=new Float32Array(r*3),u=new Float32Array(r*3),y=new Float32Array(r*2),z=r>65536?new Uint32Array(l):new Uint16Array(l);let M=0,p=0;W.buildPlane(h,u,y,z,e,o,i,s,a,2,1,0,-1,-1,M,p),M+=(s+1)*(a+1),p+=s*a,W.buildPlane(h,u,y,z,e,o,-i,s,a,2,1,0,1,-1,M,p),M+=(s+1)*(a+1),p+=s*a,W.buildPlane(h,u,y,z,i,e,o,s,n,0,2,1,1,1,M,p),M+=(n+1)*(s+1),p+=n*s,W.buildPlane(h,u,y,z,i,e,-o,s,n,0,2,1,1,-1,M,p),M+=(n+1)*(s+1),p+=n*s,W.buildPlane(h,u,y,z,i,o,-e,n,a,0,1,2,-1,-1,M,p),M+=(n+1)*(a+1),p+=n*a,W.buildPlane(h,u,y,z,i,o,e,n,a,0,1,2,1,-1,M,p),Object.assign(m,{position:{size:3,data:h},normal:{size:3,data:u},uv:{size:2,data:y},index:{data:z}}),super(t,m)}}class rt extends X{constructor(t,{radius:i=.5,widthSegments:o=16,heightSegments:e=Math.ceil(o*.5),phiStart:x=0,phiLength:b=Math.PI*2,thetaStart:w=0,thetaLength:m=Math.PI,attributes:n={}}={}){const a=o,s=e,r=x,l=b,h=w,u=m,y=(a+1)*(s+1),z=a*s*6,M=new Float32Array(y*3),p=new Float32Array(y*3),A=new Float32Array(y*2),V=y>65536?new Uint32Array(z):new Uint16Array(z);let v=0,I=0,L=0,$=h+u;const j=[];let P=new G;for(let f=0;f<=s;f++){let N=[],C=f/s;for(let O=0;O<=a;O++,v++){let S=O/a,E=-i*Math.cos(r+S*l)*Math.sin(h+C*u),R=i*Math.cos(h+C*u),B=i*Math.sin(r+S*l)*Math.sin(h+C*u);M[v*3]=E,M[v*3+1]=R,M[v*3+2]=B,P.set(E,R,B).normalize(),p[v*3]=P.x,p[v*3+1]=P.y,p[v*3+2]=P.z,A[v*2]=S,A[v*2+1]=1-C,N.push(I++)}j.push(N)}for(let f=0;f<s;f++)for(let N=0;N<a;N++){let C=j[f][N+1],O=j[f][N],S=j[f+1][N],E=j[f+1][N+1];(f!==0||h>0)&&(V[L*3]=C,V[L*3+1]=O,V[L*3+2]=E,L++),(f!==s-1||$<Math.PI)&&(V[L*3]=O,V[L*3+1]=S,V[L*3+2]=E,L++)}Object.assign(n,{position:{size:3,data:M},normal:{size:3,data:p},uv:{size:2,data:A},index:{data:V}}),super(t,n)}}class Y extends X{constructor(t,{radiusTop:i=.5,radiusBottom:o=.5,height:e=1,radialSegments:x=8,heightSegments:b=1,openEnded:w=!1,thetaStart:m=0,thetaLength:n=Math.PI*2,attributes:a={}}={}){const s=x,r=b,l=m,h=n,u=w?0:o&&i?2:1,y=(s+1)*(r+1+u)+u,z=s*r*6+u*s*3,M=new Float32Array(y*3),p=new Float32Array(y*3),A=new Float32Array(y*2),V=y>65536?new Uint32Array(z):new Uint16Array(z);let v=0,I=0;const L=[];$(),w||(i&&j(!0),o&&j(!1));function $(){let P,f;const N=new G,C=(o-i)/e;for(f=0;f<=r;f++){const O=[],S=f/r,E=S*(o-i)+i;for(P=0;P<=s;P++){const R=P/s,B=R*h+l,ot=Math.sin(B),nt=Math.cos(B);M.set([E*ot,(.5-S)*e,E*nt],v*3),N.set(ot,C,nt).normalize(),p.set([N.x,N.y,N.z],v*3),A.set([R,1-S],v*2),O.push(v++)}L.push(O)}for(P=0;P<s;P++)for(f=0;f<r;f++){const O=L[f][P],S=L[f+1][P],E=L[f+1][P+1],R=L[f][P+1];V.set([O,S,R,S,E,R],I*3),I+=2}}function j(P){let f;const N=P===!0?i:o,C=P===!0?1:-1,O=v;for(M.set([0,.5*e*C,0],v*3),p.set([0,C,0],v*3),A.set([.5,.5],v*2),v++,f=0;f<=s;f++){const E=f/s*h+l,R=Math.cos(E),B=Math.sin(E);M.set([N*B,.5*e*C,N*R],v*3),p.set([0,C,0],v*3),A.set([R*.5+.5,B*.5*C+.5],v*2),v++}for(f=0;f<s;f++){const S=O+f+1;P?V.set([S,S+1,O],I*3):V.set([S+1,S,O],I*3),I++}}Object.assign(a,{position:{size:3,data:M},normal:{size:3,data:p},uv:{size:2,data:A},index:{data:V}}),super(t,a)}}const Yt=`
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
`,It=`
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
`,et=`
    precision highp float;
    uniform float uTime;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    varying vec2 vUv;
    const vec3 L = vec3(-0.55, 0.75, 0.65);
`,Jt=`
    ${et}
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
            base *= 1.0 - 0.3 * seam;
            base *= 0.82 + 0.3 * smoothstep(-1.0, 1.0, vObj.y);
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
`,Et=`
    uniform vec3 uRingN;
    uniform mat3 uRingM;
    const vec3 LO = vec3(-0.55, 0.75, 0.65);
    float ringDensity(float u) {
        float rings = 0.5 + 0.5 * sin(u * 70.0) * sin(u * 23.0 + 1.0);
        float gap = smoothstep(0.0, 0.03, abs(u - 0.58));
        float fine = 0.5 + 0.5 * sin(u * 260.0);
        return smoothstep(0.0, 0.06, u) * smoothstep(1.0, 0.9, u) * (0.25 + 0.6 * rings) * (0.8 + 0.2 * fine) * gap;
    }
`,Qt=`
    ${et}
    ${It}
    ${Et}
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj);
        float sp = uTime * 0.1;
        p = vec3(p.x * cos(sp) - p.z * sin(sp), p.y, p.x * sin(sp) + p.z * cos(sp));
        float warp = fbm(p * 2.2 + 3.0);
        float bands = sin((p.y + warp * 0.22) * 24.0) * 0.5 + 0.5;
        float broad = sin((p.y + warp * 0.35) * 7.0) * 0.5 + 0.5;
        float fine = fbm(p * vec3(2.0, 22.0, 2.0));
        float storm = smoothstep(0.1, 0.0, length((p - normalize(vec3(0.6, -0.28, 0.75))) * vec3(1.0, 2.4, 1.0)));
        vec3 deep = vec3(0.03, 0.13, 0.09);
        vec3 mid = vec3(0.13, 0.36, 0.17);
        vec3 hi = vec3(0.5, 0.74, 0.3);
        vec3 cream = vec3(0.82, 0.88, 0.62);
        vec3 c = mix(deep, mid, broad * 0.8 + bands * 0.2);
        c = mix(c, hi, smoothstep(0.45, 0.95, fine) * (0.25 + 0.5 * broad));
        c = mix(c, cream, smoothstep(0.78, 1.0, bands * fine * 1.6) * 0.35);
        c = mix(c, vec3(0.92, 0.82, 0.48), storm * 0.75);
        c *= 0.9 + 0.2 * fine;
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
`,Zt=`
    ${et}
    ${It}
    float craters(vec3 p) {
        vec3 i = floor(p);
        vec3 f = fract(p);
        float m = 1.0;
        for (int x = -1; x <= 1; x++) {
            for (int y = -1; y <= 1; y++) {
                for (int z = -1; z <= 1; z++) {
                    vec3 g = vec3(float(x), float(y), float(z));
                    vec3 o = hash33(i + g);
                    m = min(m, length(g + o - f));
                }
            }
        }
        return m;
    }
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj) * 4.0;
        float cr = craters(p);
        float bowl = smoothstep(0.36, 0.18, cr);
        float rimLight = smoothstep(0.42, 0.36, cr) - smoothstep(0.36, 0.3, cr);
        float tone = 0.74 + 0.1 * fbm(p * 1.5) - 0.2 * bowl + 0.08 * rimLight;
        float lit = smoothstep(-0.15, 0.75, dot(N, normalize(L)));
        vec3 col = vec3(tone) * vec3(0.95, 0.97, 1.0) * (0.12 + 1.0 * lit);
        col += vec3(0.25, 0.4, 0.3) * pow(1.0 - max(dot(N, V), 0.0), 3.0) * 0.5;
        gl_FragColor = vec4(col, 1.0);
    }
`,te=`
    ${et}
    ${Et}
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
`,ee=`
    ${et}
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
`,Rt=`
    attribute vec3 position;
    attribute vec2 uv;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    varying vec2 vUv;
    void main() {
        vUv = uv;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`,Ut=`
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
`;function oe(U,t,i){const o=[];for(let n=0;n<t.length-1;n++){const a=t[Math.max(n-1,0)],s=t[n],r=t[n+1],l=t[Math.min(n+2,t.length-1)];for(let h=0;h<6;h++){const u=h/6,y=u*u,z=y*u;o.push([.5*(2*s[0]+(-a[0]+r[0])*u+(2*a[0]-5*s[0]+4*r[0]-l[0])*y+(-a[0]+3*s[0]-3*r[0]+l[0])*z),.5*(2*s[1]+(-a[1]+r[1])*u+(2*a[1]-5*s[1]+4*r[1]-l[1])*y+(-a[1]+3*s[1]-3*r[1]+l[1])*z)])}}o.push(t[t.length-1]);const e=[],x=[],b=[],w=[];for(let n=0;n<o.length;n++){const a=o[Math.max(n-1,0)],s=o[Math.min(n+1,o.length-1)],r=s[0]-a[0],l=s[1]-a[1],h=Math.hypot(r,l)||1,u=l/h,y=-r/h;for(let z=0;z<=i;z++){const M=z/i*Math.PI*2,p=Math.cos(M),A=Math.sin(M);e.push(o[n][0]*A,o[n][1],o[n][0]*p),x.push(u*A,y,u*p),b.push(z/i,n/(o.length-1))}}const m=i+1;for(let n=0;n<o.length-1;n++)for(let a=0;a<i;a++){const s=n*m+a,r=s+1,l=s+m,h=l+1;w.push(s,l,r,r,l,h)}return new X(U,{position:{size:3,data:new Float32Array(e)},normal:{size:3,data:new Float32Array(x)},uv:{size:2,data:new Float32Array(b)},index:{data:new Uint16Array(w)}})}function ne(U,t,i,o){const e=[],x=[],b=[],w=[];for(let m=0;m<=o;m++){const n=m/o*Math.PI*2,a=Math.cos(n),s=Math.sin(n);if(e.push(a*t,0,s*t,a*i,0,s*i),x.push(0,1,0,0,1,0),b.push(0,m/o,1,m/o),m<o){const r=m*2;w.push(r,r+1,r+2,r+1,r+3,r+2)}}return new X(U,{position:{size:3,data:new Float32Array(e)},normal:{size:3,data:new Float32Array(x)},uv:{size:2,data:new Float32Array(b)},index:{data:new Uint16Array(w)}})}function ie(U){const t=window.innerWidth<768,i=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;let o;try{o=new Wt({canvas:U,alpha:!0,antialias:!t,premultipliedAlpha:!0,dpr:Math.min(window.devicePixelRatio||1,t?1:1.5)})}catch{return()=>{}}const e=o.gl;e.clearColor(0,0,0,0);const x=new Xt(e,{fov:35});x.position.set(0,.2,10),x.lookAt([0,0,0]);const b=new k,w=new k;w.setParent(b);const m=new k,n=new k;m.setParent(w),n.setParent(w);const a=[];let s=null;const r=(c,d={},F=Yt)=>{const g={uTime:{value:0},uColor:{value:d.color||[1,1,1]},uColor2:{value:d.color2||d.color||[1,1,1]},uShade:{value:d.shade||[.05,.06,.1]},uRim:{value:d.rim||[0,0,0]},uMode:{value:d.mode||0},uAmbient:{value:d.ambient??0},uSpec:{value:d.spec??0},uRays:{value:d.rays?1:0},uRingN:{value:[0,1,0]},uRingM:{value:[1,0,0,0,1,0,0,0,1]}};return d.ring&&(s=g),a.push(g.uTime),new Ht(e,{vertex:F,fragment:c,cullFace:d.twoSided||d.transparent?null:e.BACK,transparent:!!d.transparent,depthWrite:!d.transparent,uniforms:g})},l=(c,d,F)=>{const g=new dt(e,{geometry:c,program:d});return g.setParent(F),g},h=c=>r(Jt,c),u=new k;u.setParent(m);const y=r(Qt,{ring:!0}),z=s;l(new rt(e,{radius:1.25,widthSegments:64,heightSegments:48}),y,u);const M=l(ne(e,1.65,2.7,128),r(te,{transparent:!0,ring:!0}),u);M.rotation.x=.28,M.rotation.z=-.32,M.updateMatrix();const p=M.matrix,A=[p[0],p[1],p[2],p[4],p[5],p[6],p[8],p[9],p[10]],V=[p[4],p[5],p[6]];z.uRingN.value=V,s.uRingM.value=A;const v=new dt(e,{geometry:new W(e,{width:1,height:1}),program:r(Ut,{color:[.45,.85,.2],transparent:!0},Rt)});v.scale.set(5.4,5.4,1),v.setParent(u),v.position.z=-1.6;const I=new k;I.setParent(m),l(new rt(e,{radius:.3,widthSegments:40,heightSegments:28}),r(Zt),I).position.set(2.8,.85,0);const $=new k;$.setParent(m),$.rotation.z=.45;const j=new k;j.setParent($),j.position.set(0,0,3),j.scale.set(1,1,1);const P=h({color:[.92,.76,.3],shade:[.25,.14,.04],spec:.8,rim:[.2,.15,.05]}),f=h({color:[.86,.88,.92],shade:[.1,.12,.18],spec:.7,rim:[.1,.14,.22]}),N=l(new Y(e,{radiusTop:.2,radiusBottom:.2,height:.36,radialSegments:8}),P,j);N.rotation.z=Math.PI/2;const C=l(new Y(e,{radiusTop:.025,radiusBottom:.025,height:1.3,radialSegments:6}),f,j);C.rotation.z=Math.PI/2;const O=r(ee,{twoSided:!0});[-1,1].forEach(c=>{[.62,1.26].forEach(d=>{const F=l(new W(e,{width:.6,height:.34}),O,j);F.position.set(c*d,0,0),F.rotation.x=.15})}),l(new Y(e,{radiusTop:.16,radiusBottom:.02,height:.1,radialSegments:16}),f,j).position.set(0,.36,0),l(new Y(e,{radiusTop:.012,radiusBottom:.012,height:.2,radialSegments:5}),f,j).position.set(0,.24,0);const R=new k;R.setParent(n),R.position.set(2.5,1.5,-2.8),l(new rt(e,{radius:.8,widthSegments:36,heightSegments:24}),h({color:[1,.9,.45],rim:[.25,.12,0],mode:3}),R);const B=new dt(e,{geometry:new W(e,{width:1,height:1}),program:r(Ut,{color:[1,.85,.3],transparent:!0,rays:!0},Rt)});B.scale.set(6.2,6.2,1),B.setParent(R),B.position.z=-.2;const ot=h({color:[1,1,1],shade:[.66,.77,.93],ambient:.2,rim:[.12,.12,.1]}),nt=new rt(e,{radius:1,widthSegments:24,heightSegments:16}),vt=[],Tt=[[0,0,0,.6],[.7,-.1,.05,.5],[-.7,-.1,0,.48],[.25,.32,0,.5],[-.3,.25,.1,.42],[1.2,-.2,0,.34],[-1.15,-.22,0,.32],[.5,.05,.3,.4],[-.1,-.05,.35,.38]],lt=(c,d,F,g,T)=>{const _=new k;_.setParent(n),_.position.set(c,d,F),_.scale.set(g,g,g),Tt.forEach(([tt,q,at,K])=>{const Vt=l(nt,ot,_);Vt.position.set(tt,q,at),Vt.scale.set(K*1.2,K*.95,K)}),vt.push({node:_,speed:T,base:g})};lt(-2.4,1.9,-1.6,.95,.1),lt(2.2,-1.9,-1.2,1.1,.07),lt(-1.6,-.9,-.6,.7,.13);const kt=oe(e,[[.26,-1.08],[.36,-.92],[.66,-.68],[.9,-.32],[.98,.1],[.86,.55],[.55,.88],[.2,1.08],[0,1.12]],48),ut=h({color:[.56,.37,.2],shade:[.2,.12,.06]}),Bt=h({color:[1,.62,.15],rim:[.3,.1,0],mode:3}),ft=(c,d,F)=>{const g=new k;g.setParent(n),g.scale.set(c,c,c),l(kt,h({color:d,color2:F,shade:[.28,.36,.2],mode:2,ambient:.12,spec:.35,rim:[.1,.1,.06]}),g);const T=l(new Ct(e,{width:.36,height:.24,depth:.36}),ut,g);T.position.y=-1.62;const _=l(new Ct(e,{width:.42,height:.05,depth:.42}),ut,g);_.position.y=-1.5,[[-1,-1],[1,-1],[-1,1],[1,1]].forEach(([q,at])=>{const K=l(new Y(e,{radiusTop:.012,radiusBottom:.012,height:.62,radialSegments:4}),ut,g);K.position.set(q*.14,-1.2,at*.14),K.rotation.z=q*-.16,K.rotation.x=at*.16});const tt=l(new Y(e,{radiusTop:0,radiusBottom:.07,height:.26,radialSegments:10}),Bt,g);return tt.position.y=-1.18,g},st=ft(.72,[.45,.72,.1],[1,.97,.9]);st.position.set(.5,.2,.6);const gt=ft(.36,[.98,.55,.18],[1,.97,.9]);gt.position.set(-1.9,.9,-1.4);const H={nose:[0,0,.7],l:[-.55,.04,-.4],r:[.55,.04,-.4],keel:[0,-.16,-.4],tail:[0,.02,-.4]},_t=[[H.nose,H.l,H.tail],[H.nose,H.tail,H.r],[H.nose,H.keel,H.tail]],wt=[],yt=[];_t.forEach(([c,d,F])=>{const g=[d[0]-c[0],d[1]-c[1],d[2]-c[2]],T=[F[0]-c[0],F[1]-c[1],F[2]-c[2]];let _=[g[1]*T[2]-g[2]*T[1],g[2]*T[0]-g[0]*T[2],g[0]*T[1]-g[1]*T[0]];const tt=Math.hypot(..._)||1;_=_.map(q=>q/tt),[c,d,F].forEach(q=>{wt.push(...q),yt.push(..._)})});const $t=new X(e,{position:{size:3,data:new Float32Array(wt)},normal:{size:3,data:new Float32Array(yt)}}),J=new k;J.setParent(n),l($t,h({color:[1,1,1],shade:[.62,.7,.82],ambient:.1,twoSided:!0,rim:[.05,.08,.04]}),J).scale.set(.95,.95,.95);let xt=3.25,Mt=2.5,Q=0,Z=0;function bt(){if(!Q||!Z)return;const c=Math.tan(35*Math.PI/360),d=Math.max(Mt/c,xt/(Q/Z*c));x.position.set(0,.2,d)}const zt=()=>{const c=document.documentElement.getAttribute("data-theme")==="light";m.visible=!c,n.visible=c,xt=c?3.5:3.25,Mt=c?2.7:2.5,bt()},Pt=()=>{const c=U.parentElement?.getBoundingClientRect()||U.getBoundingClientRect();!c.width||!c.height||(Q=c.width,Z=c.height,o.setSize(Q,Z),x.perspective({aspect:Q/Z}),bt())};Pt(),zt();let D=null;const At=new MutationObserver(()=>{zt(),D===null&&it(performance.now())});At.observe(document.documentElement,{attributes:!0,attributeFilter:["data-theme"]});const Ft=new ResizeObserver(()=>{Pt(),D===null&&it(performance.now())});Ft.observe(U.parentElement||U);let jt=0,Nt=0;const St=c=>{jt=(c.clientX/window.innerWidth-.5)*2,Nt=(c.clientY/window.innerHeight-.5)*2};!t&&!i&&window.addEventListener("pointermove",St,{passive:!0});let mt=!0;const Gt=performance.now();function it(c){const d=(c-Gt)/1e3;a.forEach(g=>g.value=d),w.rotation.y+=(jt*.16-w.rotation.y)*.05,w.rotation.x+=(Nt*.08-w.rotation.x)*.05,I.rotation.y=d*.3,I.rotation.z=.12,$.rotation.y=-d*.5,m.position.y=Math.sin(d*.6)*.06,vt.forEach(g=>{g.node.position.x+=g.speed*.016,g.node.position.x>3.6&&(g.node.position.x=-3.6);const T=g.base*Math.min(1,Math.max(0,(3.4-Math.abs(g.node.position.x))/.9));g.node.scale.set(T,T,T)}),st.position.y=.2+Math.sin(d*.7)*.1,st.rotation.y=d*.18,st.rotation.z=Math.sin(d*.5)*.03,gt.position.y=.9+Math.sin(d*.55+1)*.08;const F=d*.35;J.position.set(Math.cos(F)*2.8,-1.1+Math.sin(F*2)*.3,Math.sin(F)*1.4+1),J.rotation.y=-F+Math.PI,J.rotation.z=Math.cos(F*2)*.2,o.render({scene:b,camera:x})}const Lt=c=>{it(c),D=requestAnimationFrame(Lt)},ht=()=>{D===null&&!i&&mt&&!document.hidden&&(D=requestAnimationFrame(Lt))},pt=()=>{D!==null&&cancelAnimationFrame(D),D=null};it(performance.now()),U.classList.add("is-ready");const Ot=new IntersectionObserver(([c])=>{mt=c.isIntersecting,mt?ht():pt()});return Ot.observe(U),document.addEventListener("visibilitychange",()=>document.hidden?pt():ht()),ht(),()=>{pt(),Ot.disconnect(),Ft.disconnect(),At.disconnect(),window.removeEventListener("pointermove",St)}}export{ie as mountScene};
